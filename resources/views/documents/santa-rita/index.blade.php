<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>DOCUMENT FOR {{strtoupper($document->template->name)}} | KAPITAN PH</title>

	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/santa-rita.css') }}">
	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/icons.css') }}">

</head>
<body>
    {{-- Remove the 'ap-paper-preview' if this is for deployment --}}
    <div class="ap-paper">

        @php
            $barangay = $document->profile;
            $constituent = $document->constituent;
            $template = $document->template;

            $view = $document->view
                ? json_decode($document->view)
                : null;
            $content = $document->content
                ? json_decode($document->content)
                : null;
            $options = $document->options
                ? json_decode($document->options)
                : null;
            $inputs = $document->inputs
                ? json_decode($document->inputs)
                : [];
            $tables = $document->tables
                ? json_decode($document->tables)
                : [];
            $approvals = $document->approvals
                ? json_decode($document->approvals)
                : null;
        @endphp

        <table class="ap-document-table" width="100%">
            <tbody>
                <tr>
                    <td width="30%">

                        @include("documents.santa-rita.sidebar", [
                            'barangay' => $barangay,
                            'constituent' => $constituent,
                            'document' => $document,
                            'template' => $template,
                            'view' => $view,
                            'content' => $content,
                            'options' => $options,
                            'inputs' => $inputs,
                        ])

                    </td>
                    <td width="70%">

                        @include("documents.santa-rita.header", [
                            'barangay' => $barangay,
                            'template' => $template,
                        ])

                        @include("documents.santa-rita.content", [
                            'barangay' => $barangay,
                            'constituent' => $constituent,
                            'document' => $document,
                            'template' => $template,
                            'document' => $document,
                            'content' => $content,
                            'options' => $options,
                            'inputs' => $inputs,
                            'approvals' => $approvals,
                        ])

                        {{-- @include("documents.santa-rita.footer", [
                            'barangay' => $barangay,
                            'options' => $options,
                            'document' => $document,
                        ]) --}}
                    </td>
                </tr>
            </tbody>
        </table>

        {{-- <table class="ap-document-table" width="100%">
            <tbody>
                <tr>
                    <td width="25%">

                        @if($view->sidebar)
                            @include("documents.{$view->sidebar}", [
                                'barangay' => $barangay,
                                'constituent' => $constituent,
                                'document' => $document,
                                'template' => $template,
                                'view' => $view,
                                'content' => $content,
                                'options' => $options,
                                'inputs' => $inputs,
                            ])
                        @else
                            @include('documents.default.sidebar', [
                                'barangay' => $barangay,
                                'constituent' => $constituent,
                                'document' => $document,
                                'template' => $template,
                                'view' => $view,
                                'content' => $content,
                                'options' => $options,
                                'inputs' => $inputs,
                            ])
                        @endif
                        
                    </td>

                    <td width="75%">

                        @if($view->content)
                            @include("documents.{$view->content}", [
                                'barangay' => $barangay,
                                'constituent' => $constituent,
                                'document' => $document,
                                'template' => $template,
                                'document' => $document,
                                'content' => $content,
                                'options' => $options,
                                'inputs' => $inputs,
                                'approvals' => $approvals,
                            ])
                        @else
                            @include("documents.default.content", [
                                'barangay' => $barangay,
                                'constituent' => $constituent,
                                'document' => $document,
                                'template' => $template,
                                'document' => $document,
                                'content' => $content,
                                'options' => $options,
                                'inputs' => $inputs,
                                'approvals' => $approvals,
                            ])
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        @if($view->footer)
            @include("documents.{$view->footer}", [
                'barangay' => $barangay,
            ])
        @else
            @include('documents.default.footer', [
                'barangay' => $barangay,
            ])
        @endif --}}

    </div>
</body>
</html>