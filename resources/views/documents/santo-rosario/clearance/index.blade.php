<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>DOCUMENT FOR {{strtoupper($document->template->name)}} | KAPITAN PH</title>

	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/santo-rosario-clearance-2.css') }}">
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

                        @include("documents.santo-rosario.clearance.sidebar", [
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

                        @include("documents.santo-rosario.clearance.header", [
                            'barangay' => $barangay,
                            'template' => $template,
                        ])

                        @include("documents.santo-rosario.clearance.content", [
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

                        {{-- @include("documents.santo-rosario.clearance.footer", [
                            'barangay' => $barangay,
                            'options' => $options,
                            'document' => $document,
                        ]) --}}
                    </td>
                </tr>
            </tbody>
        </table>

    </div>
</body>
</html>