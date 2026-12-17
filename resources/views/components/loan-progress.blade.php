@php
    // Determine step index and rejection state from the loan's status
    $steps = ['Submitted', 'Officer Review', 'Approval', 'Disbursed'];
    $rejectedAt = null; // 1 = rejected at officer stage, 2 = rejected at approver stage
    $currentStep = 1;

    switch ($loan->status) {
        case 'pending':
        case 'under_review':
            $currentStep = 2;
            break;
        case 'recommended':
            $currentStep = 3;
            break;
        case 'rejected_by_officer':
            $currentStep = 2;
            $rejectedAt = 2;
            break;
        case 'approved':
            $currentStep = 4;
            break;
        case 'rejected_by_approver':
            $currentStep = 3;
            $rejectedAt = 3;
            break;
        case 'disbursed':
        case 'closed':
            $currentStep = 5; // all complete
            break;
        default:
            $currentStep = 1;
    }
@endphp

<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="flex items-center">
        @foreach($steps as $i => $label)
            @php
                $stepNum = $i + 1;
                $isRejectedHere = $rejectedAt === $stepNum;
                $isComplete = ! $rejectedAt && $stepNum < $currentStep;
                $isCurrent = ! $rejectedAt && $stepNum === $currentStep && $currentStep <= 4;
                $isDoneAll = $currentStep === 5;
            @endphp

            <div class="flex-1 flex items-center {{ $loop->last ? '' : '' }}">
                <div class="flex flex-col items-center flex-shrink-0" style="width: 90px;">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-semibold
                        {{ $isRejectedHere ? 'bg-red-100 text-red-700 border-2 border-red-400' : '' }}
                        {{ ($isComplete || $isDoneAll) && !$isRejectedHere ? 'bg-brand-green text-white' : '' }}
                        {{ $isCurrent && !$isDoneAll ? 'bg-white text-brand-green border-2 border-brand-green' : '' }}
                        {{ !$isComplete && !$isCurrent && !$isRejectedHere && !$isDoneAll ? 'bg-gray-100 text-gray-400' : '' }}">
                        @if($isRejectedHere)
                            &times;
                        @elseif($isComplete || $isDoneAll)
                            &check;
                        @else
                            {{ $stepNum }}
                        @endif
                    </div>
                    <span class="text-xs mt-2 text-center
                        {{ $isRejectedHere ? 'text-red-600 font-medium' : '' }}
                        {{ ($isComplete || $isCurrent || $isDoneAll) && !$isRejectedHere ? 'text-gray-700 font-medium' : '' }}
                        {{ !$isComplete && !$isCurrent && !$isRejectedHere && !$isDoneAll ? 'text-gray-400' : '' }}">
                        {{ $label }}
                    </span>
                </div>

                @if(! $loop->last)
                    <div class="flex-1 h-0.5 mb-6
                        {{ $isRejectedHere ? 'bg-red-200' : (($isComplete || $isDoneAll) ? 'bg-brand-green' : 'bg-gray-200') }}">
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    @if($rejectedAt)
        <div class="mt-4 text-center text-sm text-red-600 font-medium">
            Application was rejected at the {{ $rejectedAt === 2 ? 'Officer Review' : 'Approval' }} stage.
        </div>
    @elseif($currentStep === 5)
        <div class="mt-4 text-center text-sm text-brand-green font-medium">
            Loan fully disbursed.
        </div>
    @endif
</div>
