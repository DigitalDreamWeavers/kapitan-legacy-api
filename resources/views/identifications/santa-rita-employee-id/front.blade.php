<div class="ap-content">

    {{-- <div class="ap-watermark">
        @if ($profile->barangay_logo)
            <img src="{{ env('CDN_URL', '') . '/storage/' . $profile->barangay_logo }}">
        @endif
    </div> --}}

    <div class="ap-photo">
        <img src="{{ env('CDN_URL', '') . '/storage/' . $constituent->photo}}">
    </div>

    <div class="ap-details">
        <div class="ap-name">
            <p>
                {{ $constituent->fullName()}}
            </p>
            <small style="font-family: ArialBold; font-weight: bold; font-size: 12px; letter-spacing: -1px;">
                {{ $constituent->barangay_position }}
            </small>
        </div>

        <div class="ap-other" style="margin-top: 20px;">
            <p>
                {{ $constituent->address }}
            </p>
            <small>
                ADDRESS
            </small>
        </div>

        <div class="ap-other">
            <p>
                {{ strtoupper((new \Carbon\Carbon($constituent->date_of_birth))->format('F d, Y'))}}
            </p>
            <small>
                DATE OF BIRTH
            </small>
        </div>

        <div class="ap-signature">
            
            <div class="ap-line"></div>

            <small>
                SIGNATURE
            </small>
            
        </div>
    </div>


</div>