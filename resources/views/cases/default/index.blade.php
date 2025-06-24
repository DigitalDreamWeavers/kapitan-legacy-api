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
            $view = $caseDocument->view
                ? json_decode($caseDocument->view)
                : null;
            $options = $caseDocument->options
                ? json_decode($caseDocument->options)
                : null;
            $content = $caseDocument->content
                ? json_decode($caseDocument->content)
                : null;
            $committees = $caseDocument->committees
                ? json_decode($caseDocument->committees)
                : null;
            $inputs = $caseDocument->inputs
                ? json_decode($caseDocument->inputs)
                : [];
            $tables = $caseDocument->tables
                ? json_decode($caseDocument->tables)
                : [];
        @endphp

        @if($view->index && $view->header)
            @include("cases.{$view->header}", [
                'barangay' => $barangay,
                'content' => $content
            ])
        @else
            @include('cases.default.header', [
                'barangay' => $barangay,
                'content' => $content
            ])
        @endif

        @if($view->index && $view->content)
            @include("cases.{$view->content}", [
                'case' => $case,
                'barangay' => $barangay,
                'content' => $content,
                'inputs' => $inputs,
                'options' => $options,
                'tables' => $tables,
                'committees' => $committees
            ])
        @else
            @include('cases.default.content', [
                'case' => $case,
                'barangay' => $barangay,
                'content' => $content,
                'inputs' => $inputs,
                'options' => $options,
                'tables' => $tables,
                'committees' => $committees
            ])
        @endif

    </div>
</body>
</html>