<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>CASES - CONSOLIDATED REPORT OF BARANGAY {{$barangay->barangay_name}} | BCMP</title>

	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/cases/report.css') }}">

</head>
<body>
    {{-- Remove the 'ap-paper-preview' if this is for deployment --}}
    <div class="ap-paper-landscape">

        @include('cases.report.consolidated.default.header', [
            'barangay' => $barangay,
            'from' => $from,
            'to' => $to,
        ])

        @include('cases.report.consolidated.default.content', [
            'barangay' => $barangay,
            'cases' => $cases,
            'caseSetting' => $caseSetting
        ])
    </div>
</body>
</html>