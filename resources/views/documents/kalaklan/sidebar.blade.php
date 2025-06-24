<div class="ap-sidebar-officials"
style="background-image: url({{ asset('assets/images/kalaklan/sidebar-4.jpg') }}); background-repeat: no-repeat; background-size: 400px 1300px; background-position: 50% 50%; background-color: #cccccc;">
    <p class="ap-sidebar-title">
        BARANGAY OFFICIAL
    </p>
    <p class="ap-sidebar-subtitle">
        {{$barangay->start_term}} - {{$barangay->end_term}}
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
                                {{$committee}}
                            </div>
                            
                            @endforeach
                        @endif
                        
                    </div>

                @endif

            @endif
        @endforeach
        
    </div>
</div>
