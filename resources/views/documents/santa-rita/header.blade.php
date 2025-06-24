<div class="ap-header">
    <table class="ap-header-table">
        <tbody>
            <tr>
                <td width="20%">
                    {{-- <div class="ap-header-logo">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}" height="150" width="150">
                    </div> --}}
                    
                </td>
                <td class="ap-header-table-text" width="60%">
                    <p class="ap-header-republic">Republic of the Philippines</p>
                    <p class="ap-header-city">CITY OF OLONGAPO</p>
                    <p class="ap-header-barangay">Barangay Sta. Rita</p>
                    <p class="ap-header-address">Horshoe Drive, Sta. Rita, Olongapo City</p>
                    {{-- <p class="ap-header-office">OFFICE OF THE PUNONG BARANGAY</p> --}}
                </td>
                <td width="20%">
                    <div class="ap-header-logo">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->city_logo }}" height="110" width="110">
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <div>
        <p class="ap-header-office">
            OFFICE OF THE PUNONG BARANGAY
        </p>
    </div>
</div>
