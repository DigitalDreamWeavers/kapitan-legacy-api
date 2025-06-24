<div class="ap-footer">

    <table width="100%">
        <tbody>
            <tr>
                <td width="80%">
                
                    <div>
                        <small class="ap-text">
                            CONTACT US AT:
                        </small>
                    </div>
                    <div>
                        <small class="ap-text">
                            FACEBOOK PAGE - BARANGAY STA. RITA - OLONGAPO
                        </small>
                    </div>
                    <div>
                        <small class="ap-text">
                            LANDLINE - 047 222 9295 | FRADRHU - 0931 833 0804
                        </small>
                    </div>
                    <div>
                        <small class="ap-text">
                            BPAT - 0919 739 7600 / 0945 664 9008
                        </small>
                    </div>
                    <div style="margin-top: 10px;">
                        <small class="ap-text">
                            &copy; Barangay Comprehensive Management Platform (BCMP)
                        </small>
                    </div>

                    <div style="margin-top: 10px;">
                        <p class="ap-tagline">
                            Serbisiyong May Puso at Malasakit
                        </p>
                    </div>
                </td>
                <td width="20%"
                    style="vertical-align: middle;">
                    {{-- <img src="{{ asset('assets/images/santa-rita/batang-sta-rita-logo.png') }}" height="130" width="130"> --}}
                    @if(property_exists($options, 'with_qr_code') && $options->with_qr_code)
                    <div class="ap-seal">
                        <small>
                            SCAN TO VERIFY
                        </small>
                    </div>
                
                    <div class="ap-mtop-10">
                        @php
                            $url = env('BARANGAY_ONLINE_URL') . '/documents/' . $document->slug->code;
                            $base64encode = base64_encode(\QrCode::format('png')
                                                            // ->merge(asset('image/logo/vh-favicon.jpg'), 0.2, true)
                                                            ->size(130)
                                                            ->errorCorrection('H')
                                                            ->generate($url));
                        @endphp
                        <img src="data:image/png;base64, {!! $base64encode !!} " width="130" height="130" style="display: block; margin-left: auto; margin-right: auto;">
                    </div>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

</div>