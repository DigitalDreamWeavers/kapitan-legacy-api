<div class="ap-header">
    <table class="ap-header-table">
        <tbody>
            <tr>
                <td width="25%" style="vertical-align: top;">
                    <div class="ap-header-logo" style="text-align: center;">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $profile->barangay_logo }}" height="60" width="60">
                    </div>
                    
                </td>
                <td class="ap-header-table-text" width="50%">
                    <p class="ap-header-republic">Republic of the Philippines</p>
                    <p class="ap-header-republic">Province of Zambales</p>
                    <p class="ap-header-republic">City of Olongapo</p>
                    
                </td>
                <td width="25%" style="vertical-align: top;">
                    <div class="ap-header-logo" style="text-align: center;">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $profile->city_logo }}" height="60" width="60">
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <div style="text-align: center; margin-top: 25px;">
        <p class="ap-header-barangay">
            BARANGAY STA. RITA
        </p>

        <p class="ap-header-title">
            {{$content->title}}
        </p>
    </div>
    

    {{-- <div class="ap-header-title"
    style="background: <?php echo property_exists($view, 'title_background_color') ? $view->title_background_color : ''?>">
       <p>
            {{$content->title}}
       </p>
    </div> --}}
</div>


