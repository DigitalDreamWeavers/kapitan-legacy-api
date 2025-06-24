<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>IDENTIFICATION OF {{$identification->code}} | KAPITAN PH</title>

	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/identification/kabataan/san-jose.css') }}">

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
                <td width="50%">
                    <div class="ap-identification ap-identification-front"
                    style="background-image: url({{ asset('assets/images/san-jose/kabataan-background.png') }}); background-repeat: no-repeat; background-size: cover; background-position: center; background-color: #fff;">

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
                <td width="50%">
                    <div class="ap-identification ap-identification-back">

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

        <div class="ap-identification-remarks">

            <div class="cut-line"></div>
            
            <div class="ap-header">
                <table class="ap-header-table">
                    <tbody>
                        <tr>
                            <td width="10%">
                                <div class="ap-header-logo align-right">
                                    <img src="{{ env('CDN_URL', '') . '/storage/' . $profile->barangay_logo }}" height="65" width="65">
                                </div>
                                
                            </td>
                            <td width="10%">
                                <div class="ap-header-logo">
                                    <img src="{{ env('CDN_URL', '') . '/storage/' . $profile->kabataan_logo }}" height="65" width="65">
                                </div>
                            </td>
                            <td class="ap-header-table-text" width="80%">
                                <p class="ap-header-office">SANGGUNIANG KABATAAN</p>
                                <p class="ap-header-barangay">BARANGAY {{strtoupper($profile->barangay_name)}}</p>
                                <p class="ap-header-city">{{strtoupper($profile->city_name)}}</p>
                            </td>
                            
                        </tr>
                    </tbody>
                </table>
                
            </div>
            
            <div class="ap-title">
                <h2>
                    WELCOME TO KATIPUNAN NG KABATAAN PROFILING
                </h2>
            </div>
            
            <div style="margin-top: 20px;">
                <p>
                    Attached here is your <strong>KATIPUNAN NG KABATAAN ID</strong> for your identification.
                </p>
            </div>
            


            <div style="margin-top: 30px;">
                <p>
                    <strong>Benefits of the KATIPUNAN NG KABATAAN ID and PROFILING:</strong>
                </p>
    
                <ol>
                    <li>
                        <p>
                            Every KK Identification Card holder is entitled to certain privileges and benefits to partner establishments, stores and local products like discounts, rewards, perks points or even freebies, as prescribed by the policies and memorandum of agreement to be issued and undertaken by the SK or barangay.
                        </p>
                    </li>
                    <li>
                        <p>
                            The KK Identification Card shall be considered as a competent proof of identity within the territorial jurisdiction of the Barangay or as a secondary identification card.
                        </p>
                    </li>
                    <li>
                        <p>
                            This KK Identification Card is valid until the ID holder reaches the age of 30 years old.
                        </p>
                    </li>
                    <li>
                        <p>
                            All KK ID holder will also have access and rights to future public facilities of the Sangguniang Kabataan.
                        </p>
                    </li>
                    <li>
                        <p>
                            This ID is valid in the said Barangay and can be used in transactions within the City/Municipality.
                        </p>
                    </li>
                    
                </ol>
            </div>
            

            <div style="margin-top: 70px;">

                <p>
                    Received by:
                </p>


                <div style="margin-top: 50px;">
                    <p style="margin-bottom: 0px;">
                        <strong>{{$constituent->fullName('FN MN LN')}}</strong>
                    </p>

                    <small style="margin-top: -10px; font-style: italic;">
                        (Signature over Printed Name)
                    </small>
                </div>
            </div>

            <div style="margin-top: 50px;">
                <p>
                    Date received: _____________________
                </p>
            </div>
        </div>
    </div>
</body>
</html>