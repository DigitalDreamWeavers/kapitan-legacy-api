<div class="ap-header">
    <table class="ap-header-table">
        <tbody>
            <tr>
                <td width="20%">
                    <div class="ap-header-logo">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}" height="120" width="120">
                    </div>
                    
                </td>
                <td class="ap-header-table-text" width="60%">
                    <p class="ap-header-republic">Republic of the Philippines</p>
                    <p class="ap-header-city">{{ucwords(strtolower($barangay->province_name))}}</p>
                    <p class="ap-header-city">{{ucwords(strtolower($barangay->city_name))}}</p>
                    <p class="ap-header-barangay">BARANGAY {{strtoupper($barangay->barangay_name)}}</p>
                    <p class="ap-header-office">OFFICE OF THE PUNONG BARANGAY</p>
                </td>
                <td width="20%">
                    <div class="ap-header-logo">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->city_logo }}" height="120" width="120">
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>