<div style="margin-bottom: 20px;">
    @php
        $steps = [
            'Pending' => '01',
            'Acknowledged' => '02',
            'Lab Receiving' => '03',
            'Department Receiving' => '04',
            'Processing Start' => '05'
        ];
        
        $order = [
            'Pending' => 1,
            'Acknowledged' => 2,
            'Lab Receiving' => 3,
            'Department Receiving' => 4,
            'Processing Start' => 5,
        ];
        
        $currentIdx = $order[$currentStatus] ?? 0;
    @endphp

    <div style="display: flex; align-items: center; justify-content: space-between; overflow-x: auto; padding: 10px 0; font-family: sans-serif;">
        @foreach($steps as $status => $num)
            @php
                $stepIdx = $order[$status];
                $isCompleted = $stepIdx < $currentIdx;
                $isCurrent = $stepIdx === $currentIdx;
                $isPending = $stepIdx > $currentIdx;
                
                $color = $isCompleted ? '#10b981' : ($isCurrent ? '#3b82f6' : '#9ca3af');
                $bgColor = $isCompleted ? '#d1fae5' : ($isCurrent ? '#eff6ff' : '#f3f4f6');
                $borderColor = $isCompleted ? '#10b981' : ($isCurrent ? '#3b82f6' : '#d1d5db');
            @endphp
            
            <div style="display: flex; flex-direction: column; align-items: center; text-align: center; flex: 1; position: relative;">
                <div style="
                    width: 35px; height: 35px; 
                    border-radius: 50%; 
                    display: flex; align-items: center; justify-content: center; 
                    border: 2px solid {{ $borderColor }}; 
                    background-color: {{ $bgColor }};
                    color: {{ $color }};
                    font-weight: bold;
                    font-size: 14px;
                    z-index: 2;
                ">
                    @if($isCompleted)
                        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    @else
                        {{ $num }}
                    @endif
                </div>
                <div style="margin-top: 8px; font-size: 12px; font-weight: {{ $isCurrent ? 'bold' : 'normal' }}; color: {{ $color }};">
                    {{ $status }}
                </div>
                
                @if(!$loop->last)
                    <div style="position: absolute; top: 17px; left: 50%; width: 100%; height: 2px; background-color: {{ $isCompleted ? '#10b981' : '#e5e7eb' }}; z-index: 1;"></div>
                @endif
            </div>
        @endforeach
    </div>
</div>
