<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>IDENTIFICATION OF {{$identification->code}} | KAPITAN PH</title>

	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/santa-rita-identification-2.css') }}">

</head>
<body>
    {{-- Remove the 'ap-paper-preview' if this is for deployment --}}
    <div class="ap-paper">

        @php
            $constituent = $identification->constituent;
            $profile = $identification->profile;
            $view = $identification->view
                ? json_decode($identification->view)
                : null;
            $options = $identification->options
                ? json_decode($identification->options)
                : null;
            $content = $identification->content
                ? json_decode($identification->content)
                : null;
            $approvals = $identification->approvals
                ? json_decode($identification->approvals)
                : null;
        @endphp

        <table>
            <tr>
                <td width="100%">
                    <div class="ap-identification ap-identification-front"
                        style="background-image: url({{ asset('assets/images/santa-rita/background-front-2.jpg') }}); background-repeat: no-repeat; background-size: cover; background-position: top;">

                        @if($view->header)
                            @include("identifications.{$view->header}", [
                                'province' => $profile->province,
                                'city' => $profile->city,
                                'barangay' => $profile->barangay,
                                'profile' => $profile,
                                'view' => $view,
                                'content' => $content,
                            ])
                        @else
                            @include('identifications.default.header', [
                                'province' => $profile->province,
                                'city' => $profile->city,
                                'barangay' => $profile->barangay,
                                'profile' => $profile,
                                'view' => $view,
                                'content' => $content,
                            ])
                        @endif
            
                        @if($view->front)
                            @include("identifications.{$view->front}", [
                                'constituent' => $constituent,
                                'identification' => $identification,
                                'content' => $content,
                                'options' => $options,
                            ])
                        @else
                            @include('identifications.default.front', [
                                'constituent' => $constituent,
                                'identification' => $identification,
                                'content' => $content,
                                'options' => $options,
                            ])
                        @endif
                    </div>
                </td>
            </tr>
            <tr>
                <td width="100%">
                    <div class="ap-identification ap-identification-back"
                    style="background-image: url({{ asset('assets/images/santa-rita/background-back-2.jpg') }}); background-repeat: no-repeat; background-size: cover; background-position: top;">

                        @if($view->back)
                            @include("identifications.{$view->back}", [
                                'constituent' => $constituent,
                                'profile' => $profile,
                                'identification' => $identification,
                                'approvals' => $approvals,
                                'options' => $options,
                            ])
                        @else
                            @include('identifications.default.back', [
                                'constituent' => $constituent,
                                'profile' => $profile,
                                'identification' => $identification,
                                'approvals' => $approvals,
                                'options' => $options,
                            ])
                        @endif
                    </div>
                </td>
            </tr>
        </table>

    </div>
</body>
</html>