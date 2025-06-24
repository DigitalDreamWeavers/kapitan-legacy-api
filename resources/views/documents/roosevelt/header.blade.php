<div class="ap-header">
    <table class="ap-header-table">
        <tbody>
            <tr>
                <td width="25%">
                    <div class="ap-header-logo-left">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}" height="150" width="150">
                    </div>
                    
                </td>
                <td class="ap-header-table-text" width="50%">
                    <p class="ap-header-republic">Republic of the Philippines</p>
                    <p class="ap-header-republic">Province of Bataan</p>
                    <p class="ap-header-republic">Municipality of Dinalupihan</p>
                    <p class="ap-header-barangay">BARANGAY ROOSEVELT</p>
                    <p class="ap-header-office">OFFICE OF THE PUNONG BARANGAY</p>
                </td>
                <td width="25%">
                    <div class="ap-header-logo-right">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->city_logo }}" height="150" width="150">
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="ap-header-title">
        <p>{{ $content->title }}</p>
    </div>

    {{-- <div class="ap-header-border">
        @if($template->header_border)
            <img src="{{ env('CDN_URL') . '/storage/' . $template->header_border }}">
        @else
            <img src="{{ asset('assets/images/default-border.png') }}">
        @endif
    </div> --}}
</div>


