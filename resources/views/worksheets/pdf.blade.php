<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $worksheet->title }}</title>
    <style>
        @page { margin: 18mm 16mm; }
        body { margin: 0; color: #1b2a2c; font: 12px/1.55 "DejaVu Sans", sans-serif; }
        @include('worksheets._sheet-css')
        /* dompdf knows neither Gabarito nor weight 600: use DejaVu Sans bold everywhere bold is needed */
        .sheet-head h1, .sheet-key h2 { font-family: "DejaVu Sans", sans-serif; font-weight: bold; }
        .sheet-head h1 { font-size: 20px; }
        .sheet-q__body, .choice-key { font-family: "DejaVu Sans", sans-serif; font-weight: bold; }
    </style>
</head>
<body>
    @include('worksheets._sheet')
</body>
</html>
