<div class="ap-header">
    <table class="ap-header-table">
        <tbody>
            <tr>
                <td width="35%">
                    <div class="ap-header-logo">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $profile->barangay_logo }}" height="55" width="55">
                    </div>
                    <div class="ap-header-logo">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $profile->kabataan_logo }}" height="55" width="55">
                    </div>
                </td>

                <td width="65%">
                    <p class="ap-header-republic">SANGGUNIANG KABATAAN</p>
                    <p class="ap-header-barangay">BARANGAY {{strtoupper($profile->barangay_name)}}</p>
                    <p class="ap-header-city">{{strtoupper($profile->city_name)}}</p>
                </td>
            </tr>
        </tbody>
    </table>
</div>


