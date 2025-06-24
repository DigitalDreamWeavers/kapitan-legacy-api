<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>DOCUMENT FOR {{strtoupper($document->template->name)}} | KAPITAN PH</title>

	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/roosevelt-4.css') }}">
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

        <div class="ap-document-watermark">
            @if ($barangay->barangay_logo)
                <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}">
            @endif
        </div>

        @include("documents.roosevelt.header", [
            'barangay' => $barangay,
            'template' => $template,
            'content' => $content,
        ])

        <table class="ap-document-table" width="100%">
            <tbody>
                <tr>
                    <td width="25%">

                        @include("documents.roosevelt.sidebar", [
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

                    <td width="75%">
                        @include("documents.roosevelt.content", [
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
                    </td>
                </tr>
            </tbody>
        </table>

        @include("documents.roosevelt.footer", [
            'barangay' => $barangay,
        ])

    </div>
</body>
</html>