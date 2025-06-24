<div class="ap-header">
    <div style="background-image: url({{ asset('assets/images/gordon-heights/header-background.jpg') }}); background-repeat: no-repeat; background-size: cover; background-position: center;">
        <table class="ap-header-table">
            <tbody>
                <tr>
                    <td width="20%">
                        <div class="ap-header-logo">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}" height="150" width="150">
                        </div>
                        
                    </td>
                    <td class="ap-header-table-text" width="60%">
                        <p class="ap-header-republic">REPUBLIC OF THE PHILIPPINES</p>
                        <p class="ap-header-city">{{strtoupper($barangay->city_name)}}</p>
                        <p class="ap-header-barangay">BARANGAY {{strtoupper($barangay->barangay_name)}}</p>
                        <p class="ap-header-office">OFFICE OF THE PUNONG BARANGAY</p>
                    </td>
                    <td width="20%">
                        <div class="ap-header-logo">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->city_logo }}" height="150" width="150">
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="ap-header-border">
        @if($template->header_border)
            <img src="{{ env('CDN_URL') . '/storage/' . $template->header_border }}">
        @else
            <img src="{{ asset('assets/images/default-border.png') }}">
        @endif
    </div>
</div>


