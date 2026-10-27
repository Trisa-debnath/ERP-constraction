 <!-- storage link -->
 @if ($storageLink)
     <div
         class="bg-red-50 border border-red-200 p-4 mb-4 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4 transition-all">

         {{-- Left: Icon & Message --}}
         <div class="flex items-center gap-3 text-red-800 w-full md:w-auto">
             <div class="bg-red-100 p-2 rounded-full shrink-0">
                 <i class="fas fa-exclamation-circle text-red-600 text-lg"></i>
             </div>
             <div class="text-sm">
                 <span class="font-bold">{{ __('Action Required:') }}</span>
                 {{ __('The storage link is missing. Uploaded images and files will not load.') }}
             </div>
         </div>

         {{-- Right: Actions --}}
         <div class="flex items-center gap-3 w-full md:w-auto justify-start md:justify-end">
             <code
                 class="bg-red-100 text-red-900 px-2.5 py-1 rounded-md text-xs font-mono border border-red-200 select-all">
                 {{ __('php artisan storage:link') }}
             </code>
             <span class="text-red-400 text-xs italic">{{ __('or') }}</span>
             <a href="{{ route('storage-link') }}"
                 class="bg-red-600 text-white px-4 py-1.5 rounded-[8px] text-sm font-medium hover:bg-red-700 transition-colors shadow-sm whitespace-nowrap">
                 {{ __('Fix Automatically') }}
             </a>
         </div>

     </div>
 @endif

 {{-- Mail config missing --}}
 {{-- @if (!empty($mailConfigMissing))
     <div
         class="bg-amber-50 border border-amber-200 p-4 mb-4 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4 transition-all">
         <div class="flex items-center gap-3 text-amber-800 w-full md:w-auto">
             <div class="bg-amber-100 p-2 rounded-full shrink-0">
                 <i class="fas fa-envelope text-amber-500 text-lg"></i>
             </div>
             <div class="text-sm">
                 <span class="font-bold">{{ __('Configuration Required:') }}</span>
                 {{ __('Mail server (SMTP) is not configured. Transactional emails (OTP, notifications) will not be sent.') }}
             </div>
         </div>
         <div class="flex items-center gap-3 w-full md:w-auto justify-start md:justify-end">
             <a href="{{ route('admin.mail.index') }}"
                 class="bg-amber-500 text-white px-4 py-1.5 rounded-[8px] text-sm font-medium hover:bg-amber-600 transition-colors shadow-sm whitespace-nowrap">
                 {{ __('Configure Mail') }}
             </a>
         </div>
     </div>
 @endif --}}
