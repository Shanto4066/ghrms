@extends('../layout/' . $layout)

@section('subhead')
    <title>PIM User</title>
    <style>
        .progress {
            border-radius: 2px;
        }

        .theme-progress-bar-dark {
            background-color: #434E5E;
        }

        .resume-wrapper {
            padding-top: 30px;
            padding-bottom: 60px;
        }

        .resume-wrapper-inner {
            max-width: 1000px;
        }

        .resume-header {
            background: #434E5E;
            color: rgba(255, 255, 255, 0.9);
            height: 220px;
        }

        .resume-header .picture {
            width: 220px;
        }

        .resume-header .name {
            font-size: 2.25rem;
            letter-spacing: 0.175rem;
            font-weight: 900;
        }

        .resume-header .title {
            font-size: 1.5rem;
        }

        .resume-header a {
            color: rgba(255, 255, 255, 0.6);
        }

        .resume-header a:hover {
            color: white;
        }

        .resume-social {
            font-size: 0.875rem;
        }

        .resume-social .fa-container {
            font-size: 1rem;
            display: inline-block;
            width: 24px;
            height: 24px;
            border-radius: 0.125rem;
            background: white;
            color: #434E5E;
        }

        .resume-section-title {
            font-size: 1.25rem;
            position: relative;
            color: #434E5E;
        }

        .resume-section-title:after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 1.5px;
            background: #8d9aad;
        }

        .resume-section-content {
            color: #58677c;
        }

        .resume-timeline {
            padding-left: 2rem;
        }

        .resume-timeline:before {
            content: "";
            display: inline-block;
            width: 3px;
            height: 100%;
            background: #aab4c3;
            left: 6px;
            top: 4px;
            position: absolute;
        }

        .resume-timeline-item:before {
            content: "";
            display: inline-block;
            position: absolute;
            left: -32px;
            top: 3px;
            width: 15px;
            height: 15px;
            border: 4px solid #58677c;
            background: white;
            border-radius: 50%;
        }

        .resume-progress {
            height: 0.6rem;
        }

        .resume-company-name {
            color: #58677c;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .resume-position-time {
            font-size: 0.875rem;
            color: #aab4c3;
        }

        .resume-position-title {
            font-size: 1.125rem;
            color: #434E5E;
        }

        .resume-timeline-item-desc-heading {
            font-size: 1rem;
        }

        .resume-skills-cat {
            font-size: 1rem;
            color: #434E5E;
        }

        .resume-skill-name {
            font-size: 0.8125rem;
            color: #434E5E;
        }

        .badge-light {
            color: #58677c;
            background: #F7F8FA;
        }

        .resume-degree {
            color: #434E5E;
        }

        .resume-degree-org {
            font-size: 0.875rem;
        }

        .resume-degree-time {
            color: #aab4c3;
            font-size: 0.875rem;
        }

        .resume-award-icon {
            left: 0;
            top: 4px;
            color: #aab4c3;
        }

        .resume-award-name {
            font-weight: bold;
            color: #434E5E;
        }

        .resume-award-desc {
            font-size: 0.875rem;
        }

        .resume-lang-name {
            color: #434E5E;
        }

        .footer .fa-heart {
            color: #fb866a;
        }

        @media (max-width: 767.98px) {
            .resume-wrapper {
                padding-top: 0;
            }

            .resume-header {
                height: auto;
            }

            .resume-header .picture {
                width: 120px;
                border-radius: 4px;
            }
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">P I M</h2>

    </div>

    <div class="box p-5">
        <article class="resume-wrapper text-center position-relative">
            <div class="resume-wrapper-inner mx-auto text-start bg-white shadow-lg">
                <header class="resume-header pt-4 pt-md-0">
                    <div class="row">
                        <div class="col-block col-md-auto resume-picture-holder text-center text-md-start">
                            <img class="picture" src="{{ asset('/public'.$emp->image_path) }}" alt="">
                        </div><!--//col-->
                        <div class="col">
                            <div class="row p-4 justify-content-center justify-content-md-between">
                                <div class="primary-info col-auto">
                                    <h1 class="name mt-0 mb-1 text-white text-uppercase text-uppercase">{{ $emp->full_name }}</h1>
                                    <div class="title mb-3">{{ $emp->designation->desig_name ?? '' }}</div>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><a class="text-link" href="#"><i class="far fa-envelope fa-fw me-2" data-fa-transform="grow-3"></i>{{ $emp->user->email ?? '' }}</a></li>
                                        <li><a class="text-link" href="#"><i class="fas fa-mobile-alt fa-fw me-2"
                                                    data-fa-transform="grow-6"></i>{{ $emp_contact->office_mobile }}</a></li>
                                    </ul>
                                </div><!--//primary-info-->
                                <div class="secondary-info col-auto mt-2">
                                    <ul class="resume-social list-unstyled">
                                        <li class="mb-3"><a class="text-link" href="#"><span
                                                    class="fa-container text-center me-2"><i
                                                        class="fab fa-linkedin-in fa-fw"></i></span>linkedin.com/in/stevedoe</a>
                                        </li>
                                        <li class="mb-3"><a class="text-link" href="#"><span
                                                    class="fa-container text-center me-2"><i
                                                        class="fab fa-github-alt fa-fw"></i></span>github.com/username</a>
                                        </li>
                                        <li class="mb-3"><a class="text-link" href="#"><span
                                                    class="fa-container text-center me-2"><i
                                                        class="fab fa-codepen fa-fw"></i></span>codepen.io/username/</a>
                                        </li>
                                        <li><a class="text-link" href="#"><span
                                                    class="fa-container text-center me-2"><i
                                                        class="fas fa-globe"></i></span>yourwebsite.com</a></li>
                                    </ul>
                                </div><!--//secondary-info-->
                            </div><!--//row-->

                        </div><!--//col-->
                    </div><!--//row-->
                </header>
                <div class="resume-body p-5">
                    <section class="resume-section summary-section mb-5">
                        <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Career Summary</h2>
                        <div class="resume-section-content">
                            <p class="mb-0">Summarise your career here. <a class="text-reset text-link"
                                    href="https://themes.3rdwavemedia.com/resources/sketch-template/pillar-sketch-sketch-resume-template-for-developers/"
                                    target="_blank">You can make a PDF version of your resume using our free Sketch template
                                    here</a>. Aenean commodo ligula eget dolor aenean massa. Cum sociis natoque penatibus et
                                magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec,
                                pellentesque eu. Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo
                                ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient
                                montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium
                                quis, sem. Nulla consequat massa quis enim. Donec pede justo, fringilla vel, aliquet nec,
                                vulputate eget. Lorem ipsum dolor sit amet, consectetuer adipiscing elit.</p>
                        </div>
                    </section><!--//summary-section-->
                    <div class="row">
                        <div class="col-lg-9">
                            <section class="resume-section experience-section mb-5">
                                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Work Experience
                                </h2>
                                <div class="resume-section-content">
                                    <div class="resume-timeline position-relative">
                                        <article class="resume-timeline-item position-relative pb-5">

                                            <div class="resume-timeline-item-header mb-2">
                                                <div class="d-flex flex-column flex-md-row">
                                                    <h3 class="resume-position-title font-weight-bold mb-1">Lead Developer
                                                    </h3>
                                                    <div class="resume-company-name ms-auto">Startup Hub</div>
                                                </div><!--//row-->
                                                <div class="resume-position-time">2023 - Present</div>
                                            </div><!--//resume-timeline-item-header-->
                                            <div class="resume-timeline-item-desc">
                                                <p>Role description goes here ipsum dolor sit amet, consectetuer adipiscing
                                                    elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque
                                                    penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec
                                                    quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Donec
                                                    pede justo, fringilla vel.</p>
                                                <h4 class="resume-timeline-item-desc-heading font-weight-bold">Achievements:
                                                </h4>
                                                <p>Praesentium voluptatum deleniti atque corrupti quos dolores et quas
                                                    molestias excepturi sint occaecati cupiditate non provident.</p>
                                                <ul>
                                                    <li>Lorem ipsum dolor sit amet, 80% consectetuer adipiscing elit.</li>
                                                    <li>At vero eos et accusamus et iusto odio dignissimos.</li>
                                                    <li>Blanditiis praesentium voluptatum deleniti atque corrupti.</li>
                                                    <li>Maecenas tempus tellus eget.</li>
                                                </ul>
                                                <h4 class="resume-timeline-item-desc-heading font-weight-bold">Technologies
                                                    used:</h4>
                                                <ul class="list-inline">
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Angular</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Python</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">jQuery</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Webpack</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">HTML/SASS</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">PostgresSQL</span></li>
                                                </ul>
                                            </div><!--//resume-timeline-item-desc-->

                                        </article><!--//resume-timeline-item-->

                                        <article class="resume-timeline-item position-relative pb-5">

                                            <div class="resume-timeline-item-header mb-2">
                                                <div class="d-flex flex-column flex-md-row">
                                                    <h3 class="resume-position-title font-weight-bold mb-1">Senior Software
                                                        Developer</h3>
                                                    <div class="resume-company-name ms-auto">Google</div>
                                                </div><!--//row-->
                                                <div class="resume-position-time">2019 - 2023</div>
                                            </div><!--//resume-timeline-item-header-->
                                            <div class="resume-timeline-item-desc">
                                                <p>Role description goes here ipsum dolor sit amet, consectetuer adipiscing
                                                    elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque
                                                    penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec
                                                    quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Donec
                                                    pede justo, fringilla vel.</p>
                                                <h4 class="resume-timeline-item-desc-heading font-weight-bold">Achievements
                                                </h4>
                                                <p>Cum sociis natoque penatibus et magnis dis parturient montes, nascetur
                                                    ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium
                                                    quis, sem.</p>
                                                <h4 class="resume-timeline-item-desc-heading font-weight-bold">Technologies
                                                    used:</h4>
                                                <ul class="list-inline">
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">React</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Redux</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Django</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Webpack</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">HTML/SASS</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">MySQL</span></li>
                                                </ul>
                                            </div><!--//resume-timeline-item-desc-->

                                        </article><!--//resume-timeline-item-->

                                        <article class="resume-timeline-item position-relative pb-5">

                                            <div class="resume-timeline-item-header mb-2">
                                                <div class="d-flex flex-column flex-md-row">
                                                    <h3 class="resume-position-title font-weight-bold mb-1">Co-Founder &
                                                        Lead Developer</h3>
                                                    <div class="resume-company-name ms-auto">To-do Lists</div>
                                                </div><!--//row-->
                                                <div class="resume-position-time">2015 - 2019</div>
                                            </div><!--//resume-timeline-item-header-->
                                            <div class="resume-timeline-item-desc">
                                                <p>Role description goes here ipsum dolor sit amet, consectetuer adipiscing
                                                    elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque
                                                    penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec
                                                    quam felis, ultricies nec.</p>
                                                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo
                                                    ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis
                                                    dis parturient montes.</p>
                                                <h4 class="resume-timeline-item-desc-heading font-weight-bold">Technologies
                                                    used:</h4>
                                                <ul class="list-inline">
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Django</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">JavaScript</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Node.js</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Require.js</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">HTML/SASS</span></li>
                                                </ul>
                                            </div><!--//resume-timeline-item-desc-->

                                        </article><!--//resume-timeline-item-->

                                        <article class="resume-timeline-item position-relative">

                                            <div class="resume-timeline-item-header mb-2">
                                                <div class="d-flex flex-column flex-md-row">
                                                    <h3 class="resume-position-title font-weight-bold mb-1">Web Developer
                                                        <small class="text-muted">(Intern)</small>
                                                    </h3>
                                                    <div class="resume-company-name ms-auto">Amazon</div>
                                                </div><!--//row-->
                                                <div class="resume-position-time">2014 - 2015</div>
                                            </div><!--//resume-timeline-item-header-->
                                            <div class="resume-timeline-item-desc">
                                                <p>Role description goes here ipsum dolor sit amet, consectetuer adipiscing
                                                    elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque
                                                    penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec
                                                    quam felis, ultricies nec. Fusce vulputate eleifend sapien. Vestibulum
                                                    purus quam, scelerisque ut, mollis sed, nonummy id, metus. Nullam
                                                    accumsan lorem in dui. Cras ultricies mi eu turpis hendrerit fringilla.
                                                    Vestibulum.</p>
                                                <h4 class="resume-timeline-item-desc-heading font-weight-bold">Technologies
                                                    used:</h4>
                                                <ul class="list-inline">
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Ruby on Rails</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">jQuery</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">HTML/LESS</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">MongoDB</span></li>
                                                </ul>
                                            </div><!--//resume-timeline-item-desc-->

                                        </article><!--//resume-timeline-item-->


                                    </div><!--//resume-timeline-->






                                </div>
                            </section><!--//experience-section-->
                        </div>
                        <div class="col-lg-3">
                            <section class="resume-section skills-section mb-5">
                                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Skills &amp;
                                    Tools</h2>
                                <div class="resume-section-content">
                                    <div class="resume-skill-item">
                                        <h4 class="resume-skills-cat font-weight-bold">Frontend</h4>
                                        <ul class="list-unstyled mb-4">
                                            <li class="mb-2">
                                                <div class="resume-skill-name">Angular</div>
                                                <div class="progress resume-progress">
                                                    <div class="progress-bar theme-progress-bar-dark" role="progressbar"
                                                        style="width: 98%" aria-valuenow="25" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </li>
                                            <li class="mb-2">
                                                <div class="resume-skill-name">React</div>
                                                <div class="progress resume-progress">
                                                    <div class="progress-bar theme-progress-bar-dark" role="progressbar"
                                                        style="width: 94%" aria-valuenow="25" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </li>
                                            <li class="mb-2">
                                                <div class="resume-skill-name">JavaScript</div>
                                                <div class="progress resume-progress">
                                                    <div class="progress-bar theme-progress-bar-dark" role="progressbar"
                                                        style="width: 96%" aria-valuenow="25" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </li>

                                            <li class="mb-2">
                                                <div class="resume-skill-name">Node.js</div>
                                                <div class="progress resume-progress">
                                                    <div class="progress-bar theme-progress-bar-dark" role="progressbar"
                                                        style="width: 92%" aria-valuenow="25" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </li>
                                            <li class="mb-2">
                                                <div class="resume-skill-name">HTML/CSS/SASS/LESS</div>
                                                <div class="progress resume-progress">
                                                    <div class="progress-bar theme-progress-bar-dark" role="progressbar"
                                                        style="width: 96%" aria-valuenow="25" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div><!--//resume-skill-item-->

                                    <div class="resume-skill-item">
                                        <h4 class="resume-skills-cat font-weight-bold">Backend</h4>
                                        <ul class="list-unstyled">
                                            <li class="mb-2">
                                                <div class="resume-skill-name">Python/Django</div>
                                                <div class="progress resume-progress">
                                                    <div class="progress-bar theme-progress-bar-dark" role="progressbar"
                                                        style="width: 95%" aria-valuenow="25" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </li>
                                            <li class="mb-2">
                                                <div class="resume-skill-name">Ruby/Rails</div>
                                                <div class="progress resume-progress">
                                                    <div class="progress-bar theme-progress-bar-dark" role="progressbar"
                                                        style="width: 92%" aria-valuenow="25" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </li>
                                            <li class="mb-2">
                                                <div class="resume-skill-name">PHP</div>
                                                <div class="progress resume-progress">
                                                    <div class="progress-bar theme-progress-bar-dark" role="progressbar"
                                                        style="width: 86%" aria-valuenow="25" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </li>
                                            <li class="mb-2">
                                                <div class="resume-skill-name">WordPress/Shopify</div>
                                                <div class="progress resume-progress">
                                                    <div class="progress-bar theme-progress-bar-dark" role="progressbar"
                                                        style="width: 82%" aria-valuenow="25" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div><!--//resume-skill-item-->

                                    <div class="resume-skill-item">
                                        <h4 class="resume-skills-cat font-weight-bold">Others</h4>
                                        <ul class="list-inline">
                                            <li class="list-inline-item"><span class="badge badge-light">DevOps</span>
                                            </li>
                                            <li class="list-inline-item"><span class="badge badge-light">Code
                                                    Review</span></li>
                                            <li class="list-inline-item"><span class="badge badge-light">Git</span></li>
                                            <li class="list-inline-item"><span class="badge badge-light">Unit
                                                    Testing</span></li>
                                            <li class="list-inline-item"><span
                                                    class="badge badge-light">Wireframing</span></li>
                                            <li class="list-inline-item"><span class="badge badge-light">Sketch</span>
                                            </li>
                                            <li class="list-inline-item"><span class="badge badge-light">Balsamiq</span>
                                            </li>
                                            <li class="list-inline-item"><span class="badge badge-light">WordPress</span>
                                            </li>
                                            <li class="list-inline-item"><span class="badge badge-light">Shopify</span>
                                            </li>
                                        </ul>
                                    </div><!--//resume-skill-item-->
                                </div><!--resume-section-content-->
                            </section><!--//skills-section-->
                            <section class="resume-section education-section mb-5">
                                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Education</h2>
                                <div class="resume-section-content">
                                    <ul class="list-unstyled">
                                        <li class="mb-2">
                                            <div class="resume-degree font-weight-bold">MSc in Computer Science</div>
                                            <div class="resume-degree-org">University College London</div>
                                            <div class="resume-degree-time">2013 - 2014</div>
                                        </li>
                                        <li>
                                            <div class="resume-degree font-weight-bold">BSc Maths and Physics</div>
                                            <div class="resume-degree-org">Imperial College London</div>
                                            <div class="resume-degree-time">2010 - 2013</div>
                                        </li>
                                    </ul>
                                </div>
                            </section><!--//education-section-->
                            <section class="resume-section reference-section mb-5">
                                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Awards</h2>
                                <div class="resume-section-content">
                                    <ul class="list-unstyled resume-awards-list">
                                        <li class="mb-2 ps-4 position-relative">
                                            <i class="resume-award-icon fas fa-trophy position-absolute"
                                                data-fa-transform="shrink-2"></i>
                                            <div class="resume-award-name">Award Name Lorem</div>
                                            <div class="resume-award-desc">Award desc goes here, ultricies nec,
                                                pellentesque eu, pretium quis, sem. Nulla consequat massa quis enim. Donec
                                                pede justo.</div>
                                        </li>
                                        <li class="mb-0 ps-4 position-relative">
                                            <i class="resume-award-icon fas fa-trophy position-absolute"
                                                data-fa-transform="shrink-2"></i>
                                            <div class="resume-award-name">Award Name Ipsum</div>
                                            <div class="resume-award-desc">Award desc goes here, ultricies nec,
                                                pellentesque.</div>
                                        </li>
                                    </ul>
                                </div>
                            </section><!--//interests-section-->
                            <section class="resume-section language-section mb-5">
                                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Language</h2>
                                <div class="resume-section-content">
                                    <ul class="list-unstyled resume-lang-list">
                                        <li class="mb-2"><span class="resume-lang-name font-weight-bold">English</span>
                                            <small class="text-muted font-weight-normal">(Native)</small>
                                        </li>
                                        <li class="mb-2 align-middle"><span
                                                class="resume-lang-name font-weight-bold">French</span> <small
                                                class="text-muted font-weight-normal">(Professional)</small></li>
                                        <li><span class="resume-lang-name font-weight-bold">Spanish</span> <small
                                                class="text-muted font-weight-normal">(Professional)</small></li>
                                    </ul>
                                </div>
                            </section><!--//language-section-->
                            <section class="resume-section interests-section mb-5">
                                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Interests</h2>
                                <div class="resume-section-content">
                                    <ul class="list-unstyled">
                                        <li class="mb-1">Climbing</li>
                                        <li class="mb-1">Snowboarding</li>
                                        <li class="mb-1">Cooking</li>
                                    </ul>
                                </div>
                            </section><!--//interests-section-->

                        </div>
                    </div><!--//row-->
                </div><!--//resume-body-->


            </div>
        </article>

    </div>
@endsection
@section('script')
@endsection
