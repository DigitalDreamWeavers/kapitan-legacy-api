<div class="ap-content">

    @if($identification->constituent_type_id == 1)

    <table class="ap-content-table">
        <tr>

            <td width="30%">

                <div class="ap-content-photo">
                    <img src="{{ env('CDN_URL', '') . '/storage/' . $constituent->photo}}">
                </div>

                <div class="ap-content-signature">
                    <div class="ap-line"></div>
                    
                    <small>
                        {{ $constituent->code }}
                    </small>
                </div>
            </td>

            <td width="70%">

                <div class="ap-content-details">

                    <div class="ap-watermark">
                        <img src="{{ asset('assets/images/kabataan-id/sk-logo.png') }}">
                    </div>

                    <div class="ap-name">
    
                        <p>
                            {{ $constituent->fullName()}}
                        </p>
                    </div>
    
                    <div class="ap-other">
                        <table width="100%">
                            <tr>
                                <td colspan="3" width="100%">
                                    <div class="ap-details">
                                        
                                        <p>
                                            {{ $constituent->address }}
                                        </p>
                                        <small>
                                            ADDRESS
                                        </small>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td width="30%">
                                    <div class="ap-details">
                                        
                                        <p>
                                            {{ strtoupper((new \Carbon\Carbon($constituent->date_of_birth))->format('M d, Y'))}}
                                        </p>
                                        <small>
                                            DATE OF BIRTH
                                        </small>
                                    </div>
                                    
                                </td>
                                <td width="30%">
                                    <div class="ap-details">
                                        
                                        <p>
                                            {{ $constituent->genders[$constituent->gender]}}
                                        </p>
                                        <small>
                                            GENDER
                                        </small>
                                    </div>
                                    
                                </td>
                                <td width="30%">
                                    @if(property_exists($options, 'with_expiration_date') && $options->with_expiration_date)
                                    <div class="ap-details">
                                        @php

                                        if($options->expiration_date->default === 'months'):
                                            $expirationDate = now()->addMonths($options->expiration_date->months)->format('M d, Y');
                                        elseif($options->expiration_date->default === 'specific'):
                                            $expirationDate = (new \Carbon\Carbon($options->expiration_date->specific))->format('M d, Y');
                                        else:
                                            $expirationDate = now()->addMonths(12)->format('M d, Y');
                                        endif;

                                        @endphp
                                        <p>
                                            {{strtoupper( $expirationDate )}}
                                        </p>
                                        <small>
                                            VALID UNTIL
                                        </small>
                                    </div>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </td>

            
        </tr>
    </table>

    @endif
</div>