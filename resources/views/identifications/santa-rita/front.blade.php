<div class="ap-content">

    @if($identification->constituent_type_id == 1)

    <table class="ap-content-table">
        <tr>
            <td width="40%">

                <div class="ap-content-photo">
                    <img src="{{ env('CDN_URL', '') . '/storage/' . $constituent->photo}}">
                </div>

                <div class="ap-content-signature">
                    
                    <small>
                        {{ $constituent->code }}
                    </small>
                </div>
            </td>
            <td width="60%">
                <div class="ap-content-watermark">
                    @if ($profile->barangay_logo)
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $profile->barangay_logo }}">
                    @endif
                </div>
                <div class="ap-content-details">
                    
                    <div class="ap-name">
    
                        <p>
                            {{ $constituent->fullName()}}
                        </p>
                        <small>
                            NAME
                        </small>
                    </div>

                    <div class="ap-other">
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
            </td>

            
        </tr>
    </table>

    @endif
</div>