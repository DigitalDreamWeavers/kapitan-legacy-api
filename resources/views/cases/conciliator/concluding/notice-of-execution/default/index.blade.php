<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>{{$caseDocument->name}} - {{$case->case_no}} | BCMP</title>

	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/cases/default.css') }}">
    <link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/icons.css') }}">

</head>
<body>
    {{-- Remove the 'ap-paper-preview' if this is for deployment --}}
    <div class="ap-paper">

        @php
            $barangay = $case->profile;
            $keyword = $caseDocument->keyword;
            $document = json_decode($caseDocument->document);
            $inputs = $caseDocument->inputs
                ? json_decode($caseDocument->inputs)
                : null;

            $view = $document->view ?: null;
            $header = $document->header ?: null;
            $content = $document->content ?: null;
            $approval = $document->approval;
        @endphp

        @if($document->path && $view->header)
            @include("cases.{$document->path}.{$view->header}", [
                'barangay' => $barangay,
                'header' => $header,
            ])
        @else
            @include('cases.concluding.notice-of-execution.default.header', [
                'barangay' => $barangay,
                'header' => $header,
            ])
        @endif

        @if($document->path && $view->content)
            @include("cases.{$document->path}.{$view->content}", [
                'barangay' => $barangay,
                'case' => $case,
                'content' => $content,
                'inputs' => $inputs,
                'approval' => $approval
            ])
        @else
            @include('cases.concluding.notice-of-execution.default.content', [
                'barangay' => $barangay,
                'content' => $content,
                'inputs' => $inputs,
                'approval' => $approval
            ])
        @endif

    </div>
</body>
</html>