/*!
 * avro-bangla.js — English (Avro phonetic) → Bangla for any <input>/<textarea>.
 * Engine + dictionary: npm "@msishamim/avro" (OmicronLab Avro Phonetic, MPL-1.1), loaded at runtime.
 * This file adds: Bangladeshi name list, Md./Mst. abbreviations, Title-case name handling, candidate chips.
 *
 * QUICK USE (Blade):
 *   <textarea id="en" data-avro-target="#bn" data-avro-candidates="#cands"></textarea>
 *   <div id="cands"></div>
 *   <textarea id="bn" name="name_bn" readonly></textarea>
 *   <script src="{{ asset('js/avro-bangla.js') }}"></script>
 *
 * Optional attributes on the SOURCE element:
 *   data-avro-target="#selector"       Bangla output field (required for auto-bind)
 *   data-avro-candidates="#selector"   container that shows alternative spellings (chips)
 *   data-avro-name-toggle="#selector"  checkbox: checked = Title-case words are plain names (default on)
 *
 * JS API:  AvroBangla.config({basePath})   AvroBangla.ready  (Promise)
 *          AvroBangla.convert(text)        AvroBangla.bind(srcEl, dstEl, {candidates, nameToggle})
 */
(function (root) {
    'use strict';

    var CONFIG = {
        // Where avro-suggest.js (+ avrolib.js, avrodict.js ...) are served from. Must end with "/".
        // Default = jsDelivr CDN. For self-hosting, copy node_modules/@msishamim/avro/src/vendor/* to public/avro/
        // and call AvroBangla.config({ basePath: '/avro/' }) BEFORE the page finishes loading.
        basePath: 'https://cdn.jsdelivr.net/npm/@msishamim/avro@0.1.0/src/vendor/',
        storageKey: 'avro.myPicks',
        injectStyles: true,
        autoBind: true
    };

    // ===== Names & abbreviations: key = lowercase English, value = Bangla (first = default, rest = chips) =====
    var NAMES = {
        // সংক্ষেপ / উপাধি (শেষের . নিজে থেকে যোগ হয়)
        'md':['মো.','মোহাম্মদ'], 'mst':['মোসাম্মৎ','মোসা:','মোছা:'], 'mosammat':['মোসাম্মৎ','মোসা:'],
        'musammat':['মোসাম্মৎ','মোসা:'],
        'most':['মোসাম্মৎ','মোসা:','মোছা:','মোস্ট'], 'mosa':['মোসাম্মৎ','মোসা:'], 'mosha':['মোসাম্মৎ','মোসা:'], 'mocha':['মোছা:','মোসাম্মৎ'],
        'mosammot':['মোসাম্মৎ','মোসা:'], 'mossammat':['মোসাম্মৎ','মোসা:'],
        'mohd':['মো.','মোহাম্মদ'], 'mhd':['মো.','মোহাম্মদ'], 'muhd':['মো.','মুহাম্মদ'], 'mo':['মো.','মো'], 'dr':['ডা.','ড.'], 'prof':['প্রফেসর','প্রফ.'],
        'mr':['মিস্টার'], 'mrs':['মিসেস'], 'ms':['মিজ'], 'miss':['মিস'],
        // নামের অংশ
        'mohammad':['মোহাম্মদ'], 'mohammed':['মোহাম্মদ'], 'mohammod':['মোহাম্মদ'], 'muhammad':['মুহাম্মদ','মোহাম্মদ'],
        'abdul':['আব্দুল'], 'abdur':['আব্দুর'], 'abu':['আবু'], 'md.':['মো.'],
        'rahman':['রহমান'], 'rahaman':['রহমান'], 'rahim':['রহিম'], 'karim':['করিম'], 'kabir':['কবির'],
        'hasan':['হাসান'], 'hassan':['হাসান'],
        'hossain':['হোসেন'], 'hossen':['হোসেন'], 'hosen':['হোসেন'], 'hussain':['হোসেন','হুসাইন'], 'hussein':['হোসেন'],
        'islam':['ইসলাম'], 'alam':['আলম'], 'ali':['আলী','আলি'], 'ahmed':['আহমেদ'], 'ahmad':['আহমদ','আহমাদ'], 'ahamed':['আহমেদ'],
        'uddin':['উদ্দিন'], 'uddon':['উদ্দিন'], 'ullah':['উল্লাহ'], 'ulla':['উল্লাহ'],
        'begum':['বেগম'], 'khatun':['খাতুন'], 'akter':['আক্তার'], 'akhter':['আখতার','আক্তার'], 'akhtar':['আখতার'],
        'sultana':['সুলতানা'], 'parvin':['পারভীন'], 'parveen':['পারভীন'], 'nasrin':['নাসরিন'],
        'yasmin':['ইয়াসমিন'], 'yeasmin':['ইয়াসমিন'], 'jahan':['জাহান'], 'afroza':['আফরোজা'],
        'fatema':['ফাতেমা'], 'fatima':['ফাতিমা','ফাতেমা'], 'ayesha':['আয়েশা'], 'aisha':['আয়েশা'], 'khadija':['খাদিজা'], 'khadiza':['খাদিজা'],
        'khan':['খান'], 'mia':['মিয়া'], 'miah':['মিয়া'], 'miya':['মিয়া'], 'sheikh':['শেখ'], 'shaikh':['শেখ'], 'shekh':['শেখ'],
        'chowdhury':['চৌধুরী'], 'choudhury':['চৌধুরী'], 'chowdhuri':['চৌধুরী'],
        'sarker':['সরকার'], 'sarkar':['সরকার'], 'talukder':['তালুকদার'], 'talukdar':['তালুকদার'],
        'howlader':['হাওলাদার'], 'mondal':['মন্ডল','মণ্ডল'], 'mandal':['মণ্ডল','মন্ডল'], 'biswas':['বিশ্বাস'],
        'molla':['মোল্লা'], 'mollah':['মোল্লা'], 'bepari':['ব্যাপারী'],
        'haque':['হক'], 'hoque':['হক'], 'huq':['হক'], 'haq':['হক'],
        'shakil':['শাকিল'], 'sakib':['সাকিব'], 'shakib':['সাকিব'], 'tariqul':['তারিকুল'], 'tarek':['তারেক'], 'tareq':['তারেক'], 'tariq':['তারিক'],
        'sonchita':['সঞ্চিতা'], 'sanchita':['সঞ্চিতা'],
        'mizanur':['মিজানুর'], 'shariful':['শরিফুল'], 'saiful':['সাইফুল'], 'rafiqul':['রফিকুল'], 'nazrul':['নজরুল'], 'atiqur':['আতিকুর'],
        'mostafa':['মোস্তফা'], 'mustafa':['মোস্তফা'], 'rashid':['রাশিদ','রশিদ'], 'rashed':['রাশেদ'], 'rina':['রিনা'],
        'anjum':['আঞ্জুম','আনজুম'], 'anjuman':['আঞ্জুমান','আনজুমান'], 'anjuara':['আঞ্জুয়ারা','আনজুয়ারা'], 'anjana':['আঞ্জানা','আনজানা'],
        'anwar':['আনোয়ার','আনওয়ার'], 'anowar':['আনোয়ার'], 'anis':['আনিস'], 'anisur':['আনিসুর'], 'anamul':['আনামুল','এনামুল'],
        'shahnaj':['শাহনাজ','শাহানাজ'], 'shahanaj':['শাহনাজ','শাহানাজ'], 'shahnaz':['শাহনাজ','শাহানাজ'], 'shahanaz':['শাহনাজ','শাহানাজ'],
        'shahnewaz':['শাহনেওয়াজ','শাহ নেওয়াজ'], 'shahriar':['শাহরিয়ার'], 'shahin':['শাহিন','শাহীন'], 'shaheen':['শাহীন','শাহিন'],
        'shahid':['শহীদ','শাহিদ'], 'shahidul':['শহিদুল','শাহিদুল'], 'shahadat':['শাহাদাত'], 'shahana':['শাহানা'], 'shamim':['শামীম','শামিম'], 'shamima':['শামীমা','শামিমা'],
        // ---- more names / surnames / places / address words ----
        'rony':['রনি'], 'rafiq':['রফিক'], 'rezwana':['রেজওয়ানা'], 'rezaul':['রেজাউল'],
        'razia':['রাজিয়া'], 'riaz':['রিয়াজ'], 'riyaz':['রিয়াজ'], 'rajon':['রাজন'],
        'ranjit':['রঞ্জিত'], 'russell':['রাসেল'], 'rasel':['রাসেল'], 'roksana':['রোকসানা'],
        'rokeya':['রোকেয়া'], 'rozina':['রোজিনা'], 'rojina':['রোজিনা'], 'rabbi':['রাব্বি','রাবি'],
        'rajib':['রাজীব','রাজিব'], 'rubaiyat':['রুবাইয়াত'], 'salma':['সালমা'], 'salman':['সালমান'],
        'sabrina':['সাবরিনা'], 'sadman':['সাদমান'], 'sarwar':['সারওয়ার','সরওয়ার'], 'sayeed':['সাঈদ'],
        'sayed':['সাঈদ','সৈয়দ'], 'syed':['সৈয়দ'], 'sajal':['সজল'], 'sanjida':['সানজিদা'],
        'sanjoy':['সঞ্জয়'], 'shafiq':['শফিক'], 'shafiqul':['শফিকুল'], 'safiq':['সফিক'],
        'safiqul':['সফিকুল'], 'sharif':['শরিফ','শরীফ'], 'shariar':['শাহরিয়ার'], 'shefali':['শেফালী','শেফালি'],
        'shahnur':['শাহনূর'], 'shakhawat':['শাখাওয়াত'], 'shohag':['সোহাগ'], 'sohag':['সোহাগ'],
        'shohel':['সোহেল'], 'sohel':['সোহেল'], 'sohan':['সোহান'], 'sojib':['সজীব','সজিব'],
        'shorna':['স্বর্ণা'], 'shumon':['সুমন'], 'shuma':['সুমা'], 'shurovi':['সুরভী','সুরভি'],
        'shamsuzzaman':['শামসুজ্জামান'], 'shahidur':['শহিদুর','শাহিদুর'], 'najmul':['নাজমুল'], 'nazmul':['নাজমুল'],
        'nazma':['নাজমা'], 'nazia':['নাজিয়া'], 'nazneen':['নাজনীন'], 'nazrin':['নাজরিন'],
        'nazim':['নাজিম'], 'nizam':['নিজাম'], 'nur':['নুর','নূর'], 'noor':['নূর','নুর'],
        'nurul':['নুরুল','নূরুল'], 'nurjahan':['নূরজাহান'], 'nusrat':['নুসরাত'], 'nasreen':['নাসরিন'],
        'newaz':['নেওয়াজ'], 'nayeem':['নাঈম'], 'nayem':['নায়েম','নাঈম'], 'naimul':['নাঈমুল','নাইমুল'],
        'nilufar':['নীলুফার','নিলুফার'], 'farzana':['ফারজানা'], 'fazlul':['ফজলুল'], 'fazle':['ফজলে'],
        'firoz':['ফিরোজ'], 'firoza':['ফিরোজা'], 'fahmida':['ফাহমিদা'], 'faisal':['ফয়সাল'],
        'fakrul':['ফখরুল'], 'fakhrul':['ফখরুল'], 'faruk':['ফারুক'], 'farooq':['ফারুক'],
        'hafiz':['হাফিজ'], 'hafizur':['হাফিজুর'], 'hasnat':['হাসনাত'], 'hridoy':['হৃদয়'],
        'hredoy':['হৃদয়'], 'hiron':['হিরণ','হিরন'], 'imrul':['ইমরুল'], 'ismat':['ইসমত'],
        'israt':['ইসরাত'], 'ishrat':['ইশরাত'], 'ishaq':['ইসহাক'], 'ibrahim':['ইব্রাহিম','ইব্রাহীম'],
        'ebrahim':['ইব্রাহিম'], 'eakub':['ইয়াকুব'], 'yakub':['ইয়াকুব'], 'eleyas':['ইলিয়াস'],
        'emon':['ইমন'], 'eusuf':['ইউসুফ'], 'yusuf':['ইউসুফ'], 'yunus':['ইউনুস'],
        'yeasin':['ইয়াসিন'], 'yeamin':['ইয়ামিন'], 'zubair':['জুবায়ের','জুবাইর'], 'zubayer':['জুবায়ের'],
        'jewel':['জুয়েল'], 'jharna':['ঝর্ণা','ঝরনা'], 'jyoti':['জ্যোতি'], 'junaid':['জুনায়েদ'],
        'jui':['জুঁই'], 'jasim':['জসিম'], 'jubayer':['জুবায়ের'], 'jamal':['জামাল'],
        'kamrul':['কামরুল'], 'kamrun':['কামরুন'], 'kamruzzaman':['কামরুজ্জামান'], 'khairul':['খায়রুল'],
        'kabita':['কবিতা'], 'konika':['কণিকা','কনিকা'], 'kader':['কাদের'], 'quader':['কাদের'],
        'qamrul':['কামরুল'], 'quamrul':['কামরুল'], 'kashem':['কাশেম'], 'kobir':['কবির'],
        'kulsum':['কুলসুম'], 'khokon':['খোকন'], 'liton':['লিটন'], 'lily':['লিলি'],
        'lucky':['লাকী'], 'lutfur':['লুৎফুর'], 'laila':['লায়লা'], 'labonno':['লাবণ্য'],
        'lokman':['লোকমান'], 'mahfuz':['মাহফুজ'], 'mahmud':['মাহমুদ'], 'mahmuda':['মাহমুদা'],
        'maksud':['মাকসুদ'], 'mamtaz':['মমতাজ'], 'mansur':['মনসুর'], 'mehnaz':['মেহনাজ'],
        'minhaz':['মিনহাজ'], 'mir':['মীর'], 'mizan':['মিজান'], 'moazzem':['মোয়াজ্জেম'],
        'mobarak':['মোবারক'], 'mobin':['মোবিন'], 'moin':['মঈন'], 'moinul':['মঈনুল'],
        'monowara':['মনোয়ারা'], 'morshed':['মোরশেদ'], 'morsheda':['মোরশেদা'], 'moslem':['মোসলেম'],
        'mosharraf':['মোশাররফ'], 'mostak':['মোস্তাক'], 'munna':['মুন্না'], 'munshi':['মুন্সী','মুন্সি'],
        'musa':['মূসা','মুসা'], 'musfiq':['মুসফিক'], 'mushtaq':['মুশতাক'], 'mehedi':['মেহেদী','মেহেদি'],
        'mehrab':['মেহরাব'], 'mithila':['মিথিলা'], 'mursalin':['মুরসালিন'], 'mushfiq':['মুশফিক'],
        'marjia':['মারজিয়া'], 'masud':['মাসুদ'], 'manik':['মানিক'], 'tahmina':['তাহমিনা'],
        'tahmid':['তাহমিদ'], 'taslima':['তাসলিমা'], 'tanzila':['তানজিলা'], 'tanzina':['তানজিনা'],
        'tanjila':['তানজিলা'], 'tanjim':['তানজিম'], 'tazrin':['তাজরিন'], 'toma':['তোমা'],
        'tofazzal':['তোফাজ্জল'], 'tofael':['তোফায়েল'], 'tushar':['তুষার'], 'tajuddin':['তাজউদ্দীন','তাজুদ্দিন'],
        'tanvir':['তানভীর','তানভির'], 'wazed':['ওয়াজেদ'], 'zahid':['জাহিদ'], 'zahir':['জহির','জাহির'],
        'zahirul':['জহিরুল'], 'zaman':['জামান'], 'zakir':['জাকির'], 'zakaria':['জাকারিয়া'],
        'zannat':['জান্নাত'], 'jannat':['জান্নাত'], 'jannatul':['জান্নাতুল'], 'zarin':['জারিন'],
        'zeba':['জেবা'], 'zesmin':['জেসমিন'], 'jesmin':['জেসমিন'], 'zia':['জিয়া'],
        'ziaur':['জিয়াউর'], 'zillur':['জিল্লুর'], 'zobayer':['জোবায়ের'], 'zohra':['জোহরা'],
        'zakia':['জাকিয়া'], 'zinnat':['জিন্নাত'], 'zinia':['জিনিয়া'], 'zafor':['জাফর'],
        'zafar':['জাফর'], 'alamgir':['আলমগীর'], 'asaduzzaman':['আসাদুজ্জামান'], 'asma':['আসমা'],
        'asha':['আশা'], 'ashraf':['আশরাফ'], 'ashraful':['আশরাফুল'], 'ayan':['আয়ান'],
        'aziz':['আজিজ'], 'azizul':['আজিজুল'], 'azad':['আজাদ'], 'azmal':['আজমল'],
        'azim':['আজিম'], 'bablu':['বাবলু'], 'bashir':['বশির','বাশির'], 'bilkis':['বিলকিস'],
        'billal':['বিল্লাল'], 'bishwajit':['বিশ্বজিৎ'], 'dalia':['ডালিয়া'], 'delwar':['দেলোয়ার'],
        'dolly':['ডলি'], 'dipa':['দীপা'], 'dipak':['দীপক'], 'gazi':['গাজী','গাজি'],
        'golam':['গোলাম'], 'golap':['গোলাপ'], 'gias':['গিয়াস'], 'omar':['ওমর'],
        'osman':['ওসমান'], 'ovi':['অভি'], 'orpita':['অর্পিতা'], 'pervez':['পারভেজ'],
        'parvez':['পারভেজ'], 'polash':['পলাশ'], 'probir':['প্রবীর'], 'purnima':['পূর্ণিমা'],
        'puja':['পূজা'], 'pinky':['পিংকি'], 'bin':['বিন'], 'binte':['বিনতে'],
        'ibne':['ইবনে'], 'al':['আল'], 'bibi':['বিবি'], 'banu':['বানু'],
        'ara':['আরা'], 'nesa':['নেছা','নেসা'], 'nessa':['নেছা','নেসা'], 'nahar':['নাহার'],
        'chandra':['চন্দ্র'], 'kumar':['কুমার'], 'das':['দাস'], 'roy':['রায়'],
        'saha':['সাহা'], 'paul':['পাল','পল'], 'ghosh':['ঘোষ'], 'dey':['দে'],
        'bose':['বসু'], 'barman':['বর্মণ'], 'majumder':['মজুমদার'], 'mitra':['মিত্র'],
        'sen':['সেন'], 'shil':['শীল'], 'nath':['নাথ'], 'dutta':['দত্ত'],
        'bhowmik':['ভৌমিক'], 'chattogram':['চট্টগ্রাম'], 'chittagong':['চট্টগ্রাম'], 'sylhet':['সিলেট'],
        'rajshahi':['রাজশাহী'], 'khulna':['খুলনা'], 'barishal':['বরিশাল'], 'barisal':['বরিশাল'],
        'rangpur':['রংপুর'], 'mymensingh':['ময়মনসিংহ'], 'comilla':['কুমিল্লা'], 'cumilla':['কুমিল্লা'],
        'gazipur':['গাজীপুর'], 'narayanganj':['নারায়ণগঞ্জ'], 'bogura':['বগুড়া'], 'bogra':['বগুড়া'],
        'jessore':['যশোর'], 'jashore':['যশোর'], 'dinajpur':['দিনাজপুর'], 'tangail':['টাঙ্গাইল'],
        'narsingdi':['নরসিংদী'], 'savar':['সাভার'], 'uttara':['উত্তরা'], 'mirpur':['মিরপুর'],
        'dhanmondi':['ধানমন্ডি'], 'banani':['বনানী'], 'mohakhali':['মহাখালী'], 'motijheel':['মতিঝিল'],
        'farmgate':['ফার্মগেট'], 'mohammadpur':['মোহাম্মদপুর'], 'badda':['বাড্ডা'], 'rampura':['রামপুরা'],
        'khilgaon':['খিলগাঁও'], 'jatrabari':['যাত্রাবাড়ী'], 'demra':['ডেমরা'], 'keraniganj':['কেরানীগঞ্জ'],
        'gulshan':['গুলশান'], 'gram':['গ্রাম'], 'village':['গ্রাম'], 'para':['পাড়া'],
        'thana':['থানা'], 'upazila':['উপজেলা'], 'upozila':['উপজেলা'], 'zila':['জেলা'],
        'jela':['জেলা'], 'union':['ইউনিয়ন'], 'ward':['ওয়ার্ড'], 'road':['রোড'],
        'house':['বাড়ি'], 'flat':['ফ্ল্যাট'], 'block':['ব্লক'], 'sector':['সেক্টর'],
        'holding':['হোল্ডিং'],
        // ---- HR / office / education / leave / relations ----
        'manager':['ম্যানেজার'], 'assistant':['অ্যাসিস্ট্যান্ট','সহকারী'], 'executive':['এক্সিকিউটিভ'], 'senior':['সিনিয়র'],
        'junior':['জুনিয়র'], 'officer':['অফিসার'], 'clerk':['ক্লার্ক'], 'peon':['পিয়ন'],
        'driver':['ড্রাইভার'], 'guard':['গার্ড'], 'security':['সিকিউরিটি'], 'accountant':['অ্যাকাউন্ট্যান্ট'],
        'engineer':['ইঞ্জিনিয়ার'], 'doctor':['ডাক্তার'], 'nurse':['নার্স'], 'teacher':['শিক্ষক','টিচার'],
        'lecturer':['প্রভাষক','লেকচারার'], 'professor':['প্রফেসর'], 'principal':['প্রিন্সিপাল','অধ্যক্ষ'], 'headmaster':['হেডমাস্টার'],
        'director':['ডিরেক্টর'], 'chairman':['চেয়ারম্যান'], 'managing':['ম্যানেজিং'], 'secretary':['সেক্রেটারি'],
        'cashier':['ক্যাশিয়ার'], 'supervisor':['সুপারভাইজার'], 'technician':['টেকনিশিয়ান'], 'operator':['অপারেটর'],
        'programmer':['প্রোগ্রামার'], 'developer':['ডেভেলপার'], 'designer':['ডিজাইনার'], 'analyst':['অ্যানালিস্ট'],
        'consultant':['কনসালট্যান্ট'], 'intern':['ইন্টার্ন'], 'trainee':['ট্রেইনি'], 'general':['জেনারেল'],
        'deputy':['ডেপুটি'], 'joint':['জয়েন্ট'], 'additional':['অ্যাডিশনাল'], 'chief':['চিফ'],
        'head':['হেড'], 'incharge':['ইনচার্জ'], 'coordinator':['কোঅর্ডিনেটর'], 'administrator':['অ্যাডমিনিস্ট্রেটর'],
        'receptionist':['রিসেপশনিস্ট'], 'cleaner':['ক্লিনার'], 'cook':['বাবুর্চি','কুক'], 'sweeper':['ঝাড়ুদার','সুইপার'],
        'mechanic':['মেকানিক'], 'electrician':['ইলেকট্রিশিয়ান'], 'plumber':['প্লাম্বার'], 'carpenter':['কার্পেন্টার'],
        'painter':['পেইন্টার'], 'tailor':['দর্জি','টেইলর'], 'farmer':['কৃষক','ফার্মার'], 'ceo':['সিইও'],
        'cfo':['সিএফও'], 'cto':['সিটিও'], 'gm':['জিএম'], 'agm':['এজিএম'],
        'dgm':['ডিজিএম'], 'hr':['এইচআর'], 'sr':['সিনিয়র'], 'jr':['জুনিয়র'],
        'asst':['অ্যাসিস্ট্যান্ট'], 'mgr':['ম্যানেজার'], 'ltd':['লিমিটেড'], 'limited':['লিমিটেড'],
        'pvt':['প্রাইভেট'], 'private':['প্রাইভেট'], 'accounts':['অ্যাকাউন্টস'], 'finance':['ফাইন্যান্স'],
        'admin':['অ্যাডমিন'], 'administration':['অ্যাডমিনিস্ট্রেশন'], 'marketing':['মার্কেটিং'], 'sales':['সেলস'],
        'production':['প্রোডাকশন'], 'quality':['কোয়ালিটি'], 'control':['কন্ট্রোল'], 'store':['স্টোর'],
        'procurement':['প্রকিউরমেন্ট'], 'logistics':['লজিস্টিকস'], 'software':['সফটওয়্যার'], 'hardware':['হার্ডওয়্যার'],
        'network':['নেটওয়ার্ক'], 'support':['সাপোর্ট'], 'service':['সার্ভিস'], 'customer':['কাস্টমার'],
        'operations':['অপারেশনস'], 'research':['রিসার্চ'], 'legal':['লিগ্যাল'], 'audit':['অডিট'],
        'compliance':['কমপ্লায়েন্স'], 'purchase':['পারচেজ'], 'maintenance':['মেইনটেন্যান্স'], 'ssc':['এসএসসি'],
        'hsc':['এইচএসসি'], 'jsc':['জেএসসি'], 'psc':['পিএসসি'], 'honours':['অনার্স'],
        'masters':['মাস্টার্স'], 'bachelor':['ব্যাচেলর'], 'diploma':['ডিপ্লোমা'], 'graduate':['গ্র্যাজুয়েট'],
        'postgraduate':['পোস্টগ্র্যাজুয়েট'], 'degree':['ডিগ্রি'], 'certificate':['সার্টিফিকেট'], 'board':['বোর্ড'],
        'university':['বিশ্ববিদ্যালয়','ইউনিভার্সিটি'], 'college':['কলেজ'], 'school':['স্কুল'], 'madrasa':['মাদ্রাসা'],
        'polytechnic':['পলিটেকনিক'], 'bsc':['বিএসসি'], 'msc':['এমএসসি'], 'bba':['বিবিএ'],
        'mba':['এমবিএ'], 'bcom':['বিকম'], 'mcom':['এমকম'], 'bss':['বিএসএস'],
        'mss':['এমএসএস'], 'phd':['পিএইচডি'], 'cse':['সিএসই'], 'eee':['ইইই'],
        'nid':['এনআইডি'], 'hindu':['হিন্দু'], 'buddhist':['বৌদ্ধ'], 'christian':['খ্রিষ্টান'],
        'muslim':['মুসলিম'], 'religion':['ধর্ম'], 'male':['পুরুষ'], 'female':['মহিলা','নারী'],
        'other':['অন্যান্য'], 'married':['বিবাহিত'], 'unmarried':['অবিবাহিত'], 'single':['অবিবাহিত'],
        'divorced':['তালাকপ্রাপ্ত'], 'widow':['বিধবা'], 'widower':['বিপত্নীক'], 'permanent':['স্থায়ী','পার্মানেন্ট'],
        'contractual':['চুক্তিভিত্তিক'], 'contract':['চুক্তি'], 'probation':['শিক্ষানবিশ','প্রবেশন'], 'temporary':['অস্থায়ী'],
        'parttime':['পার্টটাইম'], 'fulltime':['ফুলটাইম'], 'regular':['নিয়মিত','রেগুলার'], 'daily':['দৈনিক'],
        'monthly':['মাসিক'], 'salary':['বেতন'], 'basic':['মূল'], 'allowance':['ভাতা'],
        'bonus':['বোনাস'], 'overtime':['ওভারটাইম'], 'provident':['প্রভিডেন্ট'], 'gratuity':['গ্র্যাচুইটি'],
        'pension':['পেনশন'], 'tax':['ট্যাক্স'], 'insurance':['বিমা','ইনস্যুরেন্স'], 'leave':['ছুটি'],
        'casual':['নৈমিত্তিক','ক্যাজুয়াল'], 'sick':['অসুস্থতা','সিক'], 'annual':['বার্ষিক'], 'maternity':['মাতৃত্বকালীন'],
        'paternity':['পিতৃত্বকালীন'], 'earned':['অর্জিত'], 'absent':['অনুপস্থিত'], 'present':['বর্তমান','উপস্থিত','প্রেজেন্ট'],
        'holiday':['হলিডে','ছুটি'], 'father':['পিতা','বাবা'], 'mother':['মাতা','মা'], 'wife':['স্ত্রী'],
        'husband':['স্বামী'], 'daughter':['মেয়ে'], 'brother':['ভাই'], 'sister':['বোন'],
        'spouse':['স্বামী/স্ত্রী'], 'guardian':['অভিভাবক'], 'nominee':['নমিনি','মনোনীত'], 'grandfather':['দাদা'],
        'grandmother':['দাদি'], 'uncle':['চাচা'], 'aunt':['চাচি'], 'passport':['পাসপোর্ট'],
        'birth':['জন্ম'], 'license':['লাইসেন্স'], 'bank':['ব্যাংক'], 'account':['অ্যাকাউন্ট'],
        'mobile':['মোবাইল'], 'phone':['ফোন'], 'email':['ইমেইল'], 'address':['ঠিকানা','অ্যাড্রেস'],
        'nationality':['জাতীয়তা'], 'bangladeshi':['বাংলাদেশি','বাংলাদেশী'], 'blood':['রক্ত'], 'group':['গ্রুপ'],
        'joining':['যোগদান','জয়েনিং'], 'resignation':['পদত্যাগ','রেজিগনেশন'], 'termination':['চাকরিচ্যুতি','টার্মিনেশন'], 'promotion':['পদোন্নতি','প্রমোশন'],
        'transfer':['বদলি','ট্রান্সফার'], 'increment':['ইনক্রিমেন্ট'], 'appraisal':['মূল্যায়ন','অ্যাপ্রাইজাল'], 'performance':['পারফরম্যান্স'],
        'experience':['অভিজ্ঞতা','এক্সপেরিয়েন্স'], 'reference':['রেফারেন্স'], 'employee':['কর্মচারী','এমপ্লয়ী'], 'employer':['নিয়োগকর্তা'],
        'company':['কোম্পানি'], 'office':['অফিস'], 'branch':['শাখা','ব্রাঞ্চ'], 'department':['বিভাগ','ডিপার্টমেন্ট'],
        'designation':['পদবি','ডেজিগনেশন'], 'grade':['গ্রেড'], 'chakri':['চাকরি'], 'byabsha':['ব্যবসা'],
        'bebosha':['ব্যবসা'], 'krishok':['কৃষক'], 'grihini':['গৃহিণী'], 'chhatro':['ছাত্র'],
        'chhatri':['ছাত্রী'], 'kormo':['কর্ম'], 'karmochari':['কর্মচারী'], 'kormochari':['কর্মচারী'],
        'kormokorta':['কর্মকর্তা'], 'obosor':['অবসর'], 'podobi':['পদবি','পদবী'], 'bibhag':['বিভাগ'],
        'shakha':['শাখা'], 'protishthan':['প্রতিষ্ঠান'], 'karkhana':['কারখানা'], 'shromik':['শ্রমিক'],
        'mojuri':['মজুরি','মজুরী'], 'beton':['বেতন'], 'bhata':['ভাতা'], 'chhuti':['ছুটি'],
        'shikkha':['শিক্ষা'], 'joggota':['যোগ্যতা'], 'thikana':['ঠিকানা'], 'basha':['বাসা'],
        'obibahito':['অবিবাহিত'], 'bibahito':['বিবাহিত'], 'bidhoba':['বিধবা'], 'tolak':['তালাক'],
        'rokto':['রক্ত'], 'niyog':['নিয়োগ'], 'biyog':['বিয়োগ'], 'english':['ইংরেজি'],
        'arabic':['আরবি'], 'hindi':['হিন্দি'], 'urdu':['উর্দু'], 'bangla':['বাংলা'],
        'computer':['কম্পিউটার'], 'typing':['টাইপিং'], 'driving':['ড্রাইভিং'],
        // ---- form field labels ----
        'date':['তারিখ','ডেট'], 'gender':['লিঙ্গ','জেন্ডার'], 'status':['স্ট্যাটাস'], 'type':['টাইপ'],
        'number':['নম্বর'], 'code':['কোড'], 'serial':['সিরিয়াল'], 'remarks':['মন্তব্য','রিমার্কস'],
        'signature':['স্বাক্ষর','সিগনেচার'], 'photo':['ছবি','ফটো'], 'total':['মোট','টোটাল'], 'amount':['পরিমাণ','অ্যামাউন্ট'],
        'year':['বছর','ইয়ার'], 'month':['মাস'], 'yes':['হ্যাঁ','ইয়েস'], 'card':['কার্ড'],
        'staff':['স্টাফ'], 'worker':['ওয়ার্কার'], 'job':['জব','চাকরি'], 'title':['টাইটেল'],
        'identity':['পরিচয়'], 'education':['শিক্ষা','এডুকেশন'], 'qualification':['যোগ্যতা'], 'institute':['ইনস্টিটিউট'],
        'institution':['প্রতিষ্ঠান'], 'subject':['বিষয়'], 'result':['ফলাফল'], 'cgpa':['সিজিপিএ'],
        'gpa':['জিপিএ'], 'roll':['রোল'], 'registration':['রেজিস্ট্রেশন'], 'session':['সেশন'],
        'post':['ডাকঘর','পোস্ট'], 'district':['জেলা'], 'division':['বিভাগ'], 'country':['দেশ'],
        'national':['জাতীয়'], 'emergency':['জরুরি','ইমার্জেন্সি'], 'contact':['যোগাযোগ','কন্টাক্ট'], 'relation':['সম্পর্ক'],
        'occupation':['পেশা'], 'income':['আয়'], 'height':['উচ্চতা'], 'weight':['ওজন'],
        'age':['বয়স'],
        'name':['নাম','নেম'], 'of':['অফ','এর'],
        'dhaka':['ঢাকা'], 'bangladesh':['বাংলাদেশ']
    };

    // Abbreviations: a following "." is swallowed into the word (Md. -> মো.)
    var ABBR = { sr:1, jr:1, asst:1, mgr:1, ltd:1, pvt:1, md:1, mohd:1, mhd:1, muhd:1, mo:1, mst:1, most:1, mosa:1, mosha:1, mocha:1, dr:1, prof:1, mr:1, mrs:1, ms:1 };

    // ---------------------------------------------------------------- internals
    var picks = {};
    try { picks = JSON.parse(localStorage.getItem(CONFIG.storageKey) || '{}'); } catch (e) {}
    var cache = Object.create(null);
    var ready = false, loadPromise = null, bindings = [];
    var TOKEN = /([A-Za-z`]+\.?)/;

    function P() { return root.AvroPhonetic; }

    function normalise(word, nameMode) {
        if (nameMode && (/^[A-Z][a-z]*$/.test(word) || /^[A-Z]{2,}$/.test(word))) return word.toLowerCase();
        return word;
    }
    function uniq(arr) {
        var seen = {}, out = [];
        arr.forEach(function (x) { if (x && !seen[x]) { seen[x] = 1; out.push(x); } });
        return out;
    }
    function rawSuggest(word) {
        var list = [];
        try { list = root.AvroSuggest.suggest(word) || []; } catch (e) {}
        if (!list.length) { try { list = [P().parse(word)]; } catch (e) { list = [word]; } }
        return list;
    }
    function getSuggestions(word, nameMode) {
        var ck = (nameMode ? 'n:' : 'a:') + word;
        if (cache[ck]) return cache[ck];
        var norm = normalise(word, nameMode), list = [];
        if (Object.prototype.hasOwnProperty.call(NAMES, norm)) list = list.concat(NAMES[norm]);
        list = list.concat(rawSuggest(norm));
        if (norm !== word) list = list.concat(rawSuggest(word));
        return (cache[ck] = uniq(list));
    }
    function bestFor(word, nameMode) {
        return picks[word] || getSuggestions(word, nameMode)[0];
    }

    function convert(text, opts) {
        if (!ready || !text) return text || '';
        var nameMode = !(opts && opts.nameMode === false);
        return String(text).split(TOKEN).map(function (part, i, arr) {
            if (!part) return '';
            if (i % 2 === 0) {
                var colon = /^:\s/.test(part) || (part === ':' && !arr[i + 1]);          // "Father: " keeps a plain colon; "du:kho" still gives ঃ
                try { return (colon ? ':' : '') + P().parse(colon ? part.slice(1) : part); } catch (e) { return part; }
            }
            var word = part, dot = '';
            if (/\.$/.test(part)) { word = part.slice(0, -1); dot = '.'; }
            var key = normalise(word, nameMode).toLowerCase();
            var bn = bestFor(word, nameMode);
            if (dot) {
                if (ABBR[key]) return bn;
                try { dot = P().parse('.'); } catch (e) {}
            }
            return bn + dot;
        }).join('');
    }

    // ---------------------------------------------------------------- loading
    function load() {
        if (loadPromise) return loadPromise;
        loadPromise = new Promise(function (resolve, reject) {
            function finish() {
                root.AvroSuggest.ready.then(function (ok) {
                    if (!ok) return reject(new Error('Avro dictionary failed to load'));
                    setTimeout(function () {            // AvroPhonetic is set right after ready
                        ready = !!P();
                        if (!ready) return reject(new Error('AvroPhonetic missing'));
                        document.dispatchEvent(new CustomEvent('avro:ready'));
                        resolve(true);
                    }, 0);
                });
            }
            if (root.AvroSuggest) return finish();
            var s = document.createElement('script');
            s.src = CONFIG.basePath.replace(/\/?$/, '/') + 'avro-suggest.js';
            s.async = true;
            s.onload = function () { root.AvroSuggest ? finish() : reject(new Error('AvroSuggest not initialised')); };
            s.onerror = function () { reject(new Error('Could not load ' + s.src)); };
            document.head.appendChild(s);
        });
        loadPromise.catch(function (e) { console.error('[avro-bangla]', e); document.dispatchEvent(new CustomEvent('avro:error', { detail: e })); });
        return loadPromise;
    }

    // ---------------------------------------------------------------- binding
    function setOut(dst, value) {
        if ('value' in dst) {
            if (dst.value === value) return;
            dst.value = value;
            dst.dispatchEvent(new Event('input', { bubbles: true }));   // Livewire / Alpine / Vue friendly
            dst.dispatchEvent(new Event('change', { bubbles: true }));
        } else { dst.textContent = value; }
    }

    function wordAtCaret(el) {
        var text = el.value, pos = el.selectionStart || 0, re = /[A-Za-z`]+/g, m;
        while ((m = re.exec(text))) { if (pos >= m.index && pos <= m.index + m[0].length) return m[0]; }
        return '';
    }

    function bind(src, dst, o) {
        o = o || {};
        var b = { src: src, dst: dst, cands: o.candidates || null, toggle: o.nameToggle || null };
        function nameMode() { return b.toggle ? !!b.toggle.checked : true; }

        function renderCands() {
            if (!b.cands) return;
            b.cands.innerHTML = '';
            if (!ready) return;
            var w = wordAtCaret(src); if (!w) return;
            var list = getSuggestions(w, nameMode()); if (list.length < 2) return;
            var cur = bestFor(w, nameMode());
            var lab = document.createElement('span'); lab.className = 'avro-cand-label';
            lab.textContent = '"' + w + '": '; b.cands.appendChild(lab);
            list.slice(0, 8).forEach(function (c) {
                var chip = document.createElement('span');
                chip.className = 'avro-chip' + (c === cur ? ' avro-chip-active' : '');
                chip.textContent = c;
                chip.onmousedown = function (ev) { ev.preventDefault(); };
                chip.onclick = function () {
                    picks[w] = c;
                    try { localStorage.setItem(CONFIG.storageKey, JSON.stringify(picks)); } catch (e) {}
                    try { root.AvroSuggest.commit(w, c); } catch (e) {}
                    bindings.forEach(function (x) { x.update(); });
                };
                b.cands.appendChild(chip);
            });
        }
        b.update = function () {
            if (!ready) return;
            setOut(dst, convert(src.value, { nameMode: nameMode() }));
            renderCands();
        };
        src.addEventListener('input', b.update);
        ['keyup', 'click', 'focus'].forEach(function (ev) { src.addEventListener(ev, renderCands); });
        if (b.toggle) b.toggle.addEventListener('change', b.update);
        bindings.push(b);
        load().then(b.update).catch(function () {});
        return b;
    }

    function injectStyles() {
        if (!CONFIG.injectStyles || document.getElementById('avro-bangla-css')) return;
        var st = document.createElement('style'); st.id = 'avro-bangla-css';
        st.textContent = '.avro-chip{display:inline-block;margin:0 6px 6px 0;padding:4px 12px;border:1px solid #00695c;border-radius:16px;background:#fff;color:#00695c;cursor:pointer;font-size:16px}' +
            '.avro-chip:hover,.avro-chip-active{background:#00695c;color:#fff}.avro-cand-label{font-size:13px;color:#666;margin-right:6px}';
        document.head.appendChild(st);
    }

    function autoBind(scope) {
        (scope || document).querySelectorAll('[data-avro-target]').forEach(function (src) {
            if (src.__avroBound) return;
            var dst = document.querySelector(src.getAttribute('data-avro-target'));
            if (!dst) return console.warn('[avro-bangla] target not found:', src.getAttribute('data-avro-target'));
            var c = src.getAttribute('data-avro-candidates'), t = src.getAttribute('data-avro-name-toggle');
            src.__avroBound = true;
            bind(src, dst, { candidates: c && document.querySelector(c), nameToggle: t && document.querySelector(t) });
        });
    }

    root.AvroBangla = {
        config: function (o) { for (var k in o) CONFIG[k] = o[k]; return CONFIG; },
        get ready() { return load(); },
        convert: convert,
        suggestions: function (w, nameMode) { return ready ? getSuggestions(w, nameMode !== false) : []; },
        bind: bind,
        autoBind: autoBind,
        names: NAMES                       // mutate at runtime: AvroBangla.names.zakir = ['জাকির']
    };

    function boot() { injectStyles(); if (CONFIG.autoBind) autoBind(); }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot); else boot();
})(typeof window !== 'undefined' ? window : this);
