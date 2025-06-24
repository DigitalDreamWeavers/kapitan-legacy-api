<div class="ap-header">
    {{-- <table class="ap-header-table">
        <tbody>
            <tr>
                <td width="20%">
                    <div class="ap-header-logo">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}" height="100" width="100">
                    </div>
                    
                </td>
                <td class="ap-header-table-text" width="60%">
                    <p class="ap-header-republic">REPUBLIC OF THE PHILIPPINES</p>
                    <p class="ap-header-city">PROVINCE OF ZAMBALES</p>
                    <p class="ap-header-city">MUNICIPALITY OF BOTOLAN</p>
                    
                </td>
                <td width="20%">
                    <div class="ap-header-logo">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->city_logo }}" height="100" width="100">
                    </div>
                </td>
            </tr>
        </tbody>
    </table> --}}

    {{-- <p class="ap-header-barangay">
        BARANGAY SAN JUAN
    </p> --}}

    {{-- <div class="ap-header-border">
        @if($template->header_border)
            <img src="{{ env('CDN_URL') . '/storage/' . $template->header_border }}">
        @else
            <img src="{{ asset('assets/images/default-border.png') }}">
        @endif
    </div> --}}
    <div style="text-align: center;">
        <img src="{{ asset('assets/images/san-juan/header.png')  }}" width="650">
    </div>
    
</div>


