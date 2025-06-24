<div class="ap-content">

    <div class="ap-content-watermark">
        @if ($barangay->barangay_logo)
            <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}">
        @endif
    </div>

    <div class="ap-content-case">
        @if(property_exists($content, 'title') && $content->title)
            <h2 class="ap-title">
                {{strtoupper($content->title)}}
            </h2>
        @endif
        
        @if(property_exists($content, 'subtitle') && $content->subtitle)
            <p class="ap-subtitle">
                {{$content->subtitle}}
            </p>
        @endif

        <p class="ap-greetings">
            TO: <span style="font-weight: bold; text-decoration: underline;">
                @if($case->complainant_type == 1)
                    {{$case->complainantFullName('FN MI LN')}}
                @else
                    {{$case->complainant_group_name}}
                @endif
            </span>
        </p>

        <div class="ap-body">
            <p style="text-align: justify; text-indent: 50px;">
                You are hereby required to appear before me on <span style="font-weight: bold;">{{(new \Carbon\Carbon($inputs->scheduled_date))->format('F d, Y')}}</span> at <span style="font-weight: bold;">{{(new \Carbon\Carbon($inputs->scheduled_time))->format('H:iA')}}</span> for hearing your complaint.
            </p>
            <p>
                Issued this: {{now()->format('F d, Y')}}
            </p>
        </div>

    </div>

    <div class="ap-content-signature">
        <div style="margin-top: 50px;">
            <p class="ap-text" style="margin-bottom: 0px; text-decoration: underline;">
                @if($approval->right->name)
                {{strtoupper($approval->right->name)}}
                @else
                    NOT INDICATED
                @endif
            </p>
            <small class="ap-label">
                
                @if($approval->right->position)
                    {{strtoupper($approval->right->position)}}
                @else
                    NOT INDICATED
                @endif
            </small>
        </div>

        <p class="ap-notified" style="margin-top: 50px;">
            Notified this: ____________________
        </p>

        <div style="margin-top: 100px;">
            <p class="ap-text" style="margin-bottom: 0px; text-decoration: underline;">
                @if($case->complainant_type == 1)
                    {{$case->complainantFullName('FN MI LN')}}
                @else
                    {{$case->complainant_group_name}}
                @endif
            </p>
            <small class="ap-label">
                Complainant/s
            </small>
        </div>
    </div>
    

</div>