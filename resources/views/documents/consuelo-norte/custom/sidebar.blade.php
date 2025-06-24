<div class="ap-sidebar-officials">
    <p class="ap-sidebar-title">
        BARANGAY OFFICIALS
    </p>
    <p class="ap-sidebar-subtitle">
        CY {{$barangay->start_term}}-{{$barangay->end_term}}
    </p>

    @php
        $officials = $barangay->officials()->where('registered_domain', 1)->orderBy('order_no', 'asc')->get();
    @endphp

    <div class="ap-sidebar-list">
        @foreach($officials as $key => $official)

            @if($official->show_certificate)

                @if(!$key)

                    @if($official->show_certificate_photo)
                        <div class="ap-list-image">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $official->photo }}" alt="">
                        </div>
                    @endif

                    <div class="ap-list-item">
                        <p class="ap-list-item-title item-first">
                            {{strtoupper($official->prefix)}} {{strtoupper($official->name)}}
                        </p>
                        @if($official->show_certificate_position)
                            <small class="ap-list-item-subtitle">
                                {{$official->positionOptions[$official->position_id]}}
                            </small>
                        @endif
                    </div>

                @else

                    <div class="ap-list-item">
                        <p class="ap-list-item-title">
                            {{strtoupper($official->prefix)}} {{strtoupper($official->name)}}
                        </p>
                        @if($official->show_certificate_position)
                            <small class="ap-list-item-subtitle">
                                {{$official->positionOptions[$official->position_id]}}
                            </small>
                        @endif

                        @if($official->show_certificate_committees)
                            @php
                                $committees = $official->committees
                                    ? explode('~', $official->committees)
                                    : [];
                            @endphp
                            @foreach($committees as $committee)

                            <div class="ap-list-item-label">
                                {{ ucwords(strtolower($committee)) }}
                            </div>
                            
                            @endforeach
                        @endif
                        
                    </div>

                @endif

            @endif
        @endforeach
        
    </div>

    @if(property_exists($options, 'with_qr_code') && $options->with_qr_code)
    <div class="ap-seal">
        <small>
            SCAN TO VERIFY
        </small>
    </div>

    <div class="ap-mtop-15">
        @php
            $url = env('BARANGAY_ONLINE_URL') . '/documents/' . $document->slug->code;
            $base64encode = base64_encode(\QrCode::format('png')
                                            // ->merge(asset('image/logo/vh-favicon.jpg'), 0.2, true)
                                            ->size(150)
                                            ->errorCorrection('H')
                                            ->generate($url));
        @endphp
        <img src="data:image/png;base64, {!! $base64encode !!} " width="120" height="120" style="display: block; margin-left: auto; margin-right: auto;">
    </div>
    @endif
</div>