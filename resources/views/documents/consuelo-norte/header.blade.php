<div class="ap-header"
    style="background-image: url({{ asset('assets/images/consuelo-norte/top-4.png') }}); background-repeat: no-repeat; background-size: cover; background-position: center;">
    <table class="ap-header-table">
        <tbody>
            <tr>
                <td width="20%">
                    <div class="ap-header-logo">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}" height="200" width="200">
                    </div>
                    
                </td>
                <td class="ap-header-table-text" width="60%">
                    <p class="ap-header-republic">Republic of the Philippines</p>
                    <p class="ap-header-city">Province of Zambales</p>
                    <p class="ap-header-city">Municipality of San Marcelino</p>
                    <p class="ap-header-barangay">BARANGAY {{strtoupper($barangay->barangay_name)}}</p>
                    <p class="ap-header-office">OFFICE OF THE PUNONG BARANGAY</p>
                </td>
                <td width="20%">
                    <div class="ap-header-logo">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->city_logo }}" height="200" width="200">
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="ap-header-border">
        <img src="{{ asset('assets/images/consuelo-norte/header-border.png') }}">
    </div>
</div>


