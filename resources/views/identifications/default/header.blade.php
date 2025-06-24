<div class="ap-header">
    <table class="ap-header-table">
        <tbody>
            <tr>
                <td width="20%">
                    <div class="ap-header-logo">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $profile->barangay_logo }}" height="40" width="40">
                    </div>
                    
                </td>
                <td class="ap-header-table-text" width="60%">
                    <p class="ap-header-republic">REPUBLIC OF THE PHILIPPINES</p>
                    <p class="ap-header-city">{{strtoupper($profile->city_name)}}</p>
                    <p class="ap-header-barangay">BARANGAY {{strtoupper($profile->barangay_name)}}</p>
                </td>
                <td width="20%">
                    <div class="ap-header-logo">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $profile->city_logo }}" height="40" width="40">
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="ap-header-title"
    style="background: <?php echo property_exists($view, 'title_background_color') ? $view->title_background_color : ''?>">
       <p>
            {{$content->title}}
       </p>
    </div>
</div>


