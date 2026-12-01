@if(session('error'))
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-800 flex items-center justify-between shadow-xs mb-4">
        <div class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center font-bold shrink-0">
                <i class="fa-solid fa-circle-exclamation text-sm"></i>
            </span>
            <span class="text-xs sm:text-sm font-semibold">{{ session('error') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 p-1 cursor-pointer">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-800 flex items-start justify-between shadow-xs mb-4">
        <div class="flex items-start gap-3">
            <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center font-bold shrink-0 mt-0.5">
                <i class="fa-solid fa-triangle-exclamation text-sm"></i>
            </span>
            <div class="space-y-1">
                <span class="text-xs sm:text-sm font-bold block">Por favor verifique los siguientes campos:</span>
                <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700 font-medium">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 p-1 cursor-pointer">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>
    </div>
@endif
