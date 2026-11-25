<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $policy->title }}</title>
    <style>
        @page { margin: 34px 38px 30px 38px; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 9.6pt; color: #1a1a1a; line-height: 1.28; }
        table { width: 100%; border-collapse: collapse; }
        td, th { border: 0.8px solid #8c8c8c; padding: 3px 6px; vertical-align: middle; }
        p { margin: 0; }
        strong, b { font-weight: bold; }

        .page { page-break-after: always; }
        .page:last-child { page-break-after: auto; }

        .head td { border: 0; padding: 0; }
        .head { border: 0.8px solid #8c8c8c; margin-bottom: 14px; }
        .head .side { width: 150px; }
        .head .org { text-align: center; padding: 8px 0 6px; }
        .head .org .name { font-size: 15pt; font-weight: bold; }
        .head .org .dept { font-size: 9.6pt; margin-top: 2px; }
        .head .org .ver { font-size: 8.4pt; color: #595959; margin-top: 10px; }
        .head .copy { width: 150px; text-align: right; vertical-align: bottom; padding: 0 8px 7px 0; color: #000; font-weight: bold; font-size: 8.6pt; letter-spacing: .4px; }

        /* Printer-friendly: light gray headers only, black text, thin rules. */
        .bar { background: #f2f2f2; color: #000; font-weight: bold; text-transform: uppercase; font-size: 9.4pt; letter-spacing: .3px;
               padding: 3px 6px; border: 0.8px solid #8c8c8c; }
        .box { margin-bottom: 14px; }
        .intro { border: 0.8px solid #8c8c8c; border-top: 0; padding: 3px 6px; }

        .rules th { background: #f2f2f2; text-align: left; font-weight: bold; }
        .rules .no { width: 40px; text-align: center; }

        .label { background: none; font-weight: bold; }
        .details td { height: 17px; }
        .details .label { width: 18%; }
        .ack-text { font-weight: bold; border: 0.8px solid #8c8c8c; border-top: 0; padding: 4px 6px; }
        .sign .label { width: 22%; }
        .sign .tall { height: 30px; }
        .sign .short { height: 19px; }
        .nb tr:first-child td { border-top: 0; }
        .accepted { font-weight: bold; letter-spacing: .3px; }
        .tick { font-family: 'DejaVu Sans', sans-serif; }
        .muted { color: #404040; font-size: 8.6pt; }
        .note { font-style: italic; font-size: 7.8pt; margin-top: 3px; }
    </style>
</head>
<body>
@foreach ($entries as $entry)
@include('policy.pdf.pages', ['employee' => $entry['employee'], 'ack' => $entry['ack']])
@endforeach
</body>
</html>
