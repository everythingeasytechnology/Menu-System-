<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Admin Account - EverythingEasy ServiceOS</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        .country-code-select { width: 12rem; flex: 0 0 12rem; }
        .business-map-frame { position: relative; }
        .business-map-frame.map-fullscreen { position: fixed; inset: 0; z-index: 1000; margin: 0; border: 0; border-radius: 0; }
        #business-location-map { height: 19rem; z-index: 0; }
        .map-fullscreen #business-location-map { height: 100vh; }
        .leaflet-control-attribution { font-size: 9px !important; opacity: 0.75; }
        .location-pin { cursor: grab; filter: drop-shadow(0 3px 3px rgb(15 23 42 / 0.35)); }
        .location-pin:active { cursor: grabbing; }
        .map-location-control { position: absolute; top: 12px; right: 12px; z-index: 600; }
        .map-fullscreen-control { position: absolute; bottom: 28px; left: 12px; z-index: 600; }
        @media (max-width: 480px) {
            .country-code-select { width: 8.5rem; flex-basis: 8.5rem; }
        }
    </style>
</head>
<body class="min-h-full bg-bg text-ink font-sans antialiased">
<main class="min-h-screen" x-data="registrationWizard()" @keydown.escape.window="if(mapFullscreen) toggleMapFullscreen()">
    <section class="relative flex min-h-screen items-center justify-center overflow-hidden px-5 py-8 sm:px-8">
        <div class="pointer-events-none absolute inset-0 opacity-[0.35]" style="background-image: radial-gradient(circle at 1px 1px, #cbd5e1 1px, transparent 0); background-size: 22px 22px;"></div>
        <div class="relative w-full max-w-xl">
            <div class="mb-5 flex items-center justify-between">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-sm font-black text-muted transition hover:text-ink">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                    Back to login
                </a>
                <span class="rounded-full border border-orange/20 bg-orange/10 px-3 py-1.5 text-xs font-black text-orange">Step <span x-text="step"></span> of 7</span>
            </div>

            <div class="mb-5 flex gap-2" aria-label="Registration progress">
                <template x-for="number in 7" :key="number"><span class="h-1.5 flex-1 rounded-full transition-colors" :class="number <= step ? 'bg-orange' : 'bg-border'"></span></template>
            </div>

            <div class="rounded-3xl border border-border bg-card p-6 shadow-xl shadow-slate-200/70 sm:p-8">
                @if($errors->any())
                    <div class="mb-5 rounded-xl border border-danger/20 bg-danger/10 px-4 py-3 text-sm font-semibold text-danger">{{ $errors->first() }}</div>
                @endif
                <div x-show="message" x-cloak class="mb-5 rounded-xl px-4 py-3 text-sm font-semibold" :class="messageType === 'error' ? 'border border-danger/20 bg-danger/10 text-danger' : 'border border-success/20 bg-success/10 text-success'" x-text="message"></div>

                <form method="POST" action="{{ route('register.store') }}" @submit="submitting = true">
                    @csrf
                    <input type="hidden" name="business_type" :value="industry">
                    <input type="hidden" name="latitude" :value="latitude">
                    <input type="hidden" name="longitude" :value="longitude">

                    <section x-show="step === 1" x-cloak>
                        <p class="text-xs font-black uppercase tracking-wider text-orange">Your business</p>
                        <h2 class="mt-2 text-2xl font-black">What type of business do you run?</h2>
                        <p class="mt-2 text-sm text-muted">Choose the option that best describes your business.</p>
                        <div class="mt-7 grid grid-cols-2 gap-3">
                            <template x-for="item in industries" :key="item.id">
                                <button type="button" @click="industry = item.id" class="rounded-2xl border-2 p-5 text-left transition" :class="industry === item.id ? 'border-orange bg-orange/5 text-orange' : 'border-border bg-card-tint text-ink hover:border-orange/40'">
                                    <span class="text-2xl" x-text="item.icon"></span><span class="mt-3 block text-sm font-black" x-text="item.name"></span>
                                </button>
                            </template>
                        </div>
                    </section>

                    <section x-show="step === 2" x-cloak>
                        <p class="text-xs font-black uppercase tracking-wider text-orange">Business location</p>
                        <h2 class="mt-2 text-2xl font-black">Choose location</h2>
                        <p class="mt-2 text-sm text-muted">Use your current location, drag the pin or tap the map to select your exact business location.</p>
                        <div class="mt-5 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-xs font-bold text-blue-800">Used to verify customers scanning your business QR code.</div>

                        <div class="relative mt-4" @keydown.enter.prevent="searchPlace()">
                            <div class="flex rounded-xl border border-border bg-card-tint focus-within:border-orange focus-within:ring-2 focus-within:ring-orange/15">
                                <svg class="ml-3 h-5 w-5 shrink-0 self-center text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4" stroke-linecap="round"/></svg>
                                <input x-model.trim="placeQuery" type="search" placeholder="Search business name or address" class="min-w-0 flex-1 bg-transparent px-3 py-3 text-sm font-bold text-ink outline-none">
                                <button type="button" @click="searchPlace()" :disabled="searching || placeQuery.length < 3" class="m-1.5 rounded-lg bg-navy px-4 text-xs font-black text-white disabled:opacity-40" x-text="searching ? 'Searching...' : 'Search'"></button>
                            </div>
                            <div x-show="searchResults.length" x-cloak class="absolute inset-x-0 top-full z-[700] mt-1 max-h-52 overflow-y-auto rounded-xl border border-border bg-white p-1 shadow-xl">
                                <template x-for="result in searchResults" :key="result.place_id">
                                    <button type="button" @click="selectSearchResult(result)" class="block w-full rounded-lg px-3 py-2.5 text-left text-xs font-bold text-ink transition hover:bg-card-tint" x-text="result.display_name"></button>
                                </template>
                            </div>
                            <p x-show="searchError" x-cloak class="mt-1 text-xs font-semibold text-danger" x-text="searchError"></p>
                        </div>

                        <div class="business-map-frame mt-3 overflow-hidden rounded-2xl border border-border bg-card-tint" :class="{'map-fullscreen': mapFullscreen}">
                            <div id="business-location-map"></div>
                            <button type="button" @click="requestLocation" :disabled="locating" class="map-location-control inline-flex h-10 items-center gap-2 rounded-lg border border-border bg-white px-3 text-xs font-black text-ink shadow-md disabled:opacity-50" aria-label="Use current location">
                                <svg class="h-5 w-5" :class="locating ? 'animate-spin' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3" stroke-linecap="round"/></svg>
                                <span x-text="locating ? 'Locating...' : 'Current location'"></span>
                            </button>
                            <button type="button" @click="toggleMapFullscreen()" class="map-fullscreen-control inline-flex h-10 items-center gap-2 rounded-lg border border-border bg-white px-3 text-xs font-black text-ink shadow-md">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 3H3v5M16 3h5v5M8 21H3v-5M16 21h5v-5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                <span x-text="mapFullscreen ? 'Exit full screen' : 'Full screen'"></span>
                            </button>
                        </div>
                        <p class="mt-3 text-center text-xs font-bold" :class="locationError ? 'text-danger' : 'text-muted'" x-text="locationMessage"></p>
                        <p x-show="hasLocation" x-cloak class="mt-1 text-center text-xs font-semibold text-muted">Latitude: <span x-text="latitude"></span> · Longitude: <span x-text="longitude"></span></p>
                    </section>

                    <section x-show="step === 3" x-cloak>
                        <p class="text-xs font-black uppercase tracking-wider text-orange">About your business</p><h2 class="mt-2 text-2xl font-black">What's your business name?</h2><p class="mt-2 text-sm text-muted">This name will appear on your digital menu and admin account.</p>
                        <label for="business_name" class="mt-7 block text-xs font-black uppercase tracking-wider">Business name</label>
                        <input id="business_name" name="business_name" x-model.trim="businessName" value="{{ old('business_name') }}" autocomplete="organization" class="mt-2 w-full rounded-xl border border-border bg-card-tint px-4 py-3.5 text-base outline-none transition focus:border-orange focus:bg-white focus:ring-2 focus:ring-orange/15" placeholder="Enter your business name">
                    </section>

                    <section x-show="step === 4" x-cloak>
                        <p class="text-xs font-black uppercase tracking-wider text-orange">Contact number</p><h2 class="mt-2 text-2xl font-black">Your mobile number</h2><p class="mt-2 text-sm text-muted">Select your country code and enter your mobile number.</p>
                        <label for="phone" class="mt-7 block text-xs font-black uppercase tracking-wider">Mobile number</label>
                        <div class="mt-2 flex rounded-xl border border-border bg-card-tint focus-within:border-orange focus-within:ring-2 focus-within:ring-orange/15">
                            <select name="country_code" x-model="countryCode" aria-label="Country calling code" class="country-code-select min-w-0 rounded-l-xl border-0 border-r border-border bg-transparent px-3 py-3.5 text-sm font-black outline-none">
                                @foreach(config('country_codes') as $code => $country)
                                    <option value="{{ $code }}">{{ $country }} ({{ $code }})</option>
                                @endforeach
                            </select>
                            <input id="phone" name="phone" x-model="phone" @input="phone = phone.replace(/\D/g, '').slice(0, 15)" inputmode="numeric" autocomplete="tel-national" class="min-w-0 flex-1 bg-transparent px-4 py-3.5 text-base outline-none" placeholder="9876543210">
                        </div>
                    </section>

                    <section x-show="step === 5" x-cloak>
                        <p class="text-xs font-black uppercase tracking-wider text-orange">Email address</p><h2 class="mt-2 text-2xl font-black">Where can we reach you?</h2><p class="mt-2 text-sm text-muted">We'll send your verification code to this email.</p>
                        <label for="email" class="mt-7 block text-xs font-black uppercase tracking-wider">Business email</label>
                        <input id="email" name="email" type="email" x-model.trim="email" value="{{ old('email') }}" autocomplete="email" class="mt-2 w-full rounded-xl border border-border bg-card-tint px-4 py-3.5 text-base outline-none transition focus:border-orange focus:bg-white focus:ring-2 focus:ring-orange/15" placeholder="owner@example.com">
                    </section>

                    <section x-show="step === 6" x-cloak>
                        <p class="text-xs font-black uppercase tracking-wider text-orange">Secure your account</p><h2 class="mt-2 text-2xl font-black">Create a password</h2><p class="mt-2 text-sm text-muted">Use at least 8 characters.</p>
                        <div class="mt-7 grid gap-4 sm:grid-cols-2">
                            <div><label for="password" class="block text-xs font-black uppercase tracking-wider">Password</label><input id="password" name="password" :type="showPassword ? 'text' : 'password'" x-model="password" autocomplete="new-password" class="mt-2 w-full rounded-xl border border-border bg-card-tint px-4 py-3.5 outline-none focus:border-orange focus:ring-2 focus:ring-orange/15" placeholder="Minimum 8 characters"></div>
                            <div><label for="password_confirmation" class="block text-xs font-black uppercase tracking-wider">Confirm password</label><input id="password_confirmation" name="password_confirmation" :type="showPassword ? 'text' : 'password'" x-model="confirmation" autocomplete="new-password" class="mt-2 w-full rounded-xl border border-border bg-card-tint px-4 py-3.5 outline-none focus:border-orange focus:ring-2 focus:ring-orange/15" placeholder="Repeat password"></div>
                        </div>
                        <label class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-muted"><input type="checkbox" x-model="showPassword" class="rounded border-border text-orange"> Show passwords</label>
                    </section>

                    <section x-show="step === 7" x-cloak>
                        <p class="text-xs font-black uppercase tracking-wider text-orange">Email verification</p><h2 class="mt-2 text-2xl font-black">Enter your OTP</h2><p class="mt-2 text-sm text-muted">We sent a 4-digit code to <strong class="text-ink" x-text="email"></strong>.</p>
                        <label for="otp" class="mt-7 block text-xs font-black uppercase tracking-wider">Verification code</label>
                        <input id="otp" name="otp" x-model="otp" @input="otp = otp.replace(/\D/g, '').slice(0, 4)" inputmode="numeric" autocomplete="one-time-code" maxlength="4" class="mt-2 w-full rounded-xl border border-border bg-card-tint px-4 py-4 text-center text-2xl font-black tracking-[0.7em] outline-none focus:border-orange focus:ring-2 focus:ring-orange/15" placeholder="0000">
                        <button type="button" @click="sendOtp" :disabled="sendingOtp || timer > 0" class="mt-4 text-sm font-black text-orange disabled:text-muted"><span x-show="timer > 0">Resend code in <span x-text="timer"></span>s</span><span x-show="timer === 0">Resend OTP</span></button>
                    </section>

                    <div class="mt-8 flex items-center gap-3">
                        <button x-show="step > 1" type="button" @click="back" class="rounded-xl border border-border px-5 py-3 text-sm font-black text-muted transition hover:bg-card-tint">Back</button>
                        <button x-show="step < 7" type="button" @click="next" :disabled="!valid || sendingOtp" class="flex flex-1 items-center justify-center rounded-xl bg-orange px-5 py-3 text-sm font-black text-white shadow-md shadow-orange/20 transition disabled:cursor-not-allowed disabled:opacity-40"><span x-text="sendingOtp ? 'Sending OTP...' : (step === 6 ? 'Send OTP' : 'Continue')"></span></button>
                        <button x-show="step === 7" type="submit" :disabled="otp.length !== 4 || submitting" class="flex flex-1 items-center justify-center rounded-xl bg-orange px-5 py-3 text-sm font-black text-white shadow-md shadow-orange/20 disabled:opacity-40"><span x-text="submitting ? 'Creating account...' : 'Create admin account'"></span></button>
                    </div>
                </form>
            </div>
            <p class="mt-5 text-center text-sm font-semibold text-muted">Already have an account? <a href="{{ route('login') }}" class="font-black text-orange">Sign in</a></p>
        </div>
    </section>
</main>

@php
    $initialStep = match (true) {
        $errors->has('business_type') => 1,
        $errors->hasAny(['latitude', 'longitude']) => 2,
        $errors->has('business_name') => 3,
        $errors->hasAny(['country_code', 'phone']) => 4,
        $errors->has('email') => 5,
        $errors->hasAny(['password', 'password_confirmation']) => 6,
        $errors->has('otp') => 7,
        default => 1,
    };
@endphp
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
function registrationWizard() {
    let map = null;
    let marker = null;
    let locationRequestId = 0;

    return {
        step: {{ $initialStep }}, industry: @js(old('business_type', '')), businessName: @js(old('business_name', '')), latitude: @js(old('latitude', '')), longitude: @js(old('longitude', '')), countryCode: @js(old('country_code', '+91')), phone: @js(old('phone', '')), email: @js(old('email', '')),
        password: '', confirmation: '', otp: '', showPassword: false, sendingOtp: false, submitting: false, timer: 0, message: '', messageType: 'success', timerId: null,
        locating: false, locationError: false, locationMessage: 'Finding your current location...', mapFullscreen: false,
        placeQuery: '', searching: false, searchResults: [], searchError: '', lastSearchAt: 0,
        industries: @js($businessTypes->map(fn ($type) => ['id' => $type->slug, 'name' => $type->name, 'icon' => $type->icon])->values()),
        get hasLocation() { return this.latitude !== '' && this.longitude !== ''; },
        get valid() { if(this.step===1)return !!this.industry; if(this.step===2)return this.hasLocation&&!this.locating; if(this.step===3)return this.businessName.length>=3; if(this.step===4)return /^\d{6,15}$/.test(this.phone); if(this.step===5)return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.email); if(this.step===6)return this.password.length>=8&&this.password===this.confirmation; return false; },
        init(){ if(this.step===2)this.$nextTick(()=>this.openLocationStep()); },
        openLocationStep(){
            this.initializeMap();
            if(!this.hasLocation && !this.locating)this.requestLocation();
        },
        initializeMap(){
            if(map){ map.invalidateSize({pan:false}); return; }
            const startLat=this.hasLocation?Number(this.latitude):28.6139;
            const startLng=this.hasLocation?Number(this.longitude):77.2090;
            map=L.map('business-location-map',{zoomControl:true}).setView([startLat,startLng],this.hasLocation?18:5);
            map.attributionControl.setPrefix(false);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a>'}).addTo(map);
            map.on('click',event=>this.selectLocation(event.latlng,'Location selected. Drag the pin to fine-tune it.'));
            if(this.hasLocation)this.selectLocation(L.latLng(startLat,startLng),'Drag the pin or tap the map to adjust the location.');
            setTimeout(()=>map.invalidateSize({pan:false}),100);
        },
        selectLocation(point,message,recenter=false){
            locationRequestId++;
            this.locating=false;
            const position=L.latLng(point);
            this.latitude=position.lat.toFixed(7);
            this.longitude=position.lng.toFixed(7);
            if(!marker){
                const icon=L.divIcon({
                    className:'location-pin',
                    html:'<svg width="48" height="48" viewBox="0 0 24 24" fill="#FF7A00" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6a2.5 2.5 0 0 1 0 5.5Z"/></svg>',
                    iconSize:[48,48],iconAnchor:[24,44]
                });
                marker=L.marker(position,{icon,draggable:true,autoPan:true,title:'Drag to adjust business location'}).addTo(map);
                marker.on('dragstart',()=>{ locationRequestId++; this.locating=false; });
                marker.on('dragend',()=>this.selectLocation(marker.getLatLng(),'Location updated.'));
            } else {
                marker.setLatLng(position);
            }
            if(recenter)map.setView(position,18);
            this.locationError=false;
            this.locationMessage=message;
        },
        toggleMapFullscreen(){ this.mapFullscreen=!this.mapFullscreen; document.body.classList.toggle('overflow-hidden',this.mapFullscreen); this.$nextTick(()=>setTimeout(()=>map?.invalidateSize({pan:false}),100)); },
        async searchPlace(){
            if(this.placeQuery.length<3||this.searching)return;
            this.searching=true; this.searchError=''; this.searchResults=[];
            const wait=Math.max(0,1000-(Date.now()-this.lastSearchAt));
            if(wait)await new Promise(resolve=>setTimeout(resolve,wait));
            try {
                this.lastSearchAt=Date.now();
                const url='https://nominatim.openstreetmap.org/search?format=jsonv2&limit=5&addressdetails=1&q='+encodeURIComponent(this.placeQuery);
                const response=await fetch(url,{headers:{'Accept':'application/json'}});
                if(!response.ok)throw new Error('Search service is unavailable.');
                this.searchResults=await response.json();
                if(!this.searchResults.length)this.searchError='No matching business or address found.';
            } catch(error){ this.searchError=error.message || 'Unable to search right now.'; }
            finally { this.searching=false; }
        },
        selectSearchResult(result){
            this.initializeMap(); this.searchResults=[]; this.placeQuery=result.display_name;
            this.selectLocation(L.latLng(Number(result.lat),Number(result.lon)),'Search location selected. Drag the pin to fine-tune it.',true);
        },
        back(){ this.message=''; if(this.step===2){ locationRequestId++; this.locating=false; } if(this.step>1)this.step--; if(this.step===2)this.$nextTick(()=>this.openLocationStep()); },
        async next(){ this.message=''; if(!this.valid)return; if(this.step===6){ await this.sendOtp(true); } else { this.step++; if(this.step===2)this.$nextTick(()=>this.openLocationStep()); window.scrollTo({top:0,behavior:'smooth'}); } },
        requestLocation(){
            if(this.locating)return;
            this.locationError=false;
            if(!navigator.geolocation){ this.locationError=true; this.locationMessage='Location is not supported by this browser. Search or tap the map.'; return; }
            const requestId=++locationRequestId;
            this.locating=true; this.locationMessage='Getting your current location...';
            navigator.geolocation.getCurrentPosition(
                position => {
                    if(requestId!==locationRequestId)return;
                    this.initializeMap();
                    this.selectLocation(L.latLng(position.coords.latitude,position.coords.longitude),'Current location found. Drag the pin to adjust it.',true);
                },
                error => {
                    if(requestId!==locationRequestId)return;
                    this.locationError=true;
                    this.locationMessage=error.code===1?'Allow location access in your browser, or search or tap the map.':'Unable to get your current location. Try again or select it on the map.';
                    this.locating=false;
                },
                {enableHighAccuracy:true,timeout:20000,maximumAge:0}
            );
        },
        startTimer(seconds){ this.timer=seconds; clearInterval(this.timerId); this.timerId=setInterval(()=>{ if(this.timer>0)this.timer--; else clearInterval(this.timerId); },1000); },
        async sendOtp(advance=false){ this.sendingOtp=true; this.message=''; try { const response=await fetch(@js(route('register.otp')),{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},body:JSON.stringify({email:this.email})}); const data=await response.json(); if(!response.ok)throw new Error(data.message || Object.values(data.errors||{})[0]?.[0] || 'Unable to send OTP.'); this.message=data.message; this.messageType='success'; this.startTimer(60); if(advance)this.step=7; } catch(error){ this.message=error.message; this.messageType='error'; } finally { this.sendingOtp=false; } }
    }
}
</script>
</body>
</html>
