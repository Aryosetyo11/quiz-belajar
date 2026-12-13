<section data-hero3d class="hero3d relative isolate overflow-hidden border-b border-indigo-100 bg-gradient-to-br from-indigo-50 via-white to-amber-50/70 py-14 sm:py-20 lg:py-24">
    {{-- Video latar (dekoratif): dimuat oleh script hanya di layar lebar --}}
    <video class="h3d-video" data-hero3d-video data-src="{{ asset('video/hero-bg.mp4') }}" poster="{{ asset('video/hero-bg.jpg') }}" muted loop playsinline preload="none" aria-hidden="true" tabindex="-1"></video>
    <div class="h3d-veil" aria-hidden="true"></div>
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(129,140,248,.18),transparent_32%),radial-gradient(circle_at_10%_90%,rgba(251,191,36,.14),transparent_28%)]"></div>
    {{-- Lantai grid perspektif 3D --}}
    <div class="h3d-floor" aria-hidden="true"><div></div></div>

    <div class="relative mx-auto grid max-w-6xl items-center gap-16 px-6 lg:grid-cols-[1.05fr_.95fr]">
        <div class="space-y-6">
            <div class="h3d-rise inline-flex items-center gap-2 rounded-full border border-indigo-200 bg-white/90 px-4 py-2 text-xs font-bold text-indigo-800 shadow-sm" style="--d:0s"><span class="h-2 w-2 rounded-full bg-indigo-600"></span>NC Learning Center · Portal evaluasi digital</div>
            <h1 class="h3d-rise max-w-2xl text-4xl font-extrabold leading-[1.08] tracking-tight text-zinc-950 sm:text-5xl lg:text-[3.75rem]" style="--d:.08s">Ujian lebih tertata.<br><span class="h3d-shine bg-gradient-to-r from-indigo-700 via-violet-600 to-teal-700 bg-clip-text text-transparent">Belajar lebih terarah.</span></h1>
            <p class="h3d-rise max-w-xl text-base leading-7 text-zinc-600 sm:text-lg" style="--d:.16s">RuangUji membantu siswa belajar dari materi kelas dan mengikuti ujian digital. Guru mengelola kelas, bank soal, sesi ujian, pemantauan, dan penilaian dalam satu portal.</p>
            <div class="h3d-rise flex flex-wrap gap-2 text-xs font-semibold sm:text-sm" style="--d:.24s"><span class="rounded-full border border-teal-200 bg-teal-50 px-3 py-2 text-teal-900">Materi dan kelas</span><span class="rounded-full border border-indigo-200 bg-indigo-50 px-3 py-2 text-indigo-900">Ujian dan hasil belajar</span></div>
            <div class="h3d-rise flex flex-wrap items-center gap-3 pt-1" style="--d:.32s">
                <a href="{{ route('login.student') }}" class="h3d-btn inline-flex items-center gap-2.5 rounded-xl bg-indigo-700 px-6 py-3.5 text-sm font-bold text-white hover:bg-indigo-800 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-indigo-200">Masuk sebagai siswa <span aria-hidden="true">&rarr;</span></a>
                <a href="#peran" class="inline-flex items-center rounded-xl border border-zinc-300 bg-white/90 px-6 py-3.5 text-sm font-bold text-zinc-700 transition hover:border-indigo-300 hover:bg-indigo-50">Kenali RuangUji</a>
            </div>
            <p class="h3d-rise text-sm text-zinc-500" style="--d:.4s">Akun diberikan oleh pengelola sekolah atau yayasan.</p>
            <button type="button" data-hero3d-pause aria-pressed="false" class="h3d-pause text-xs font-semibold text-zinc-500 underline underline-offset-4 hover:text-indigo-700">Jeda animasi</button>
        </div>

        <div class="h3d-stage relative" data-reveal>
            <div class="absolute -inset-5 rounded-[2rem] bg-gradient-to-br from-indigo-200/60 via-amber-100/70 to-teal-100/70 blur-2xl"></div>

            {{-- Kubus 3D A-B-C-D --}}
            <div class="h3d-float h3d-cube-wrap" aria-hidden="true">
                <div class="h3d-cube">
                    <span>A</span><span>B</span><span>C</span><span>D</span><span>✓</span><span>?</span>
                </div>
            </div>

            {{-- Topi wisuda 3D --}}
            <div class="h3d-float h3d-cap-wrap" aria-hidden="true">
                <div class="h3d-cap"><i class="h3d-cap-base"></i><i class="h3d-cap-top"></i><i class="h3d-cap-tassel"></i></div>
            </div>

            {{-- Cincin orbit --}}
            <div class="h3d-orbit" aria-hidden="true"><i></i></div>

            <div class="h3d-tilt relative" data-hero3d-tilt>
                <article class="relative rounded-3xl border border-white bg-white p-5 shadow-2xl shadow-indigo-950/10 ring-1 ring-zinc-900/5 sm:p-6" aria-label="Simulasi interaktif kuis">
                    <div class="flex items-center justify-between border-b border-zinc-100 pb-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700">Q</span><div><p class="text-xs font-bold uppercase tracking-wider text-indigo-700">Coba langsung</p><h2 class="mt-0.5 text-base font-bold text-zinc-900">Kuis Matematika</h2></div></div><span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-800">Simulasi</span></div>
                    <div class="mt-5 flex items-center justify-between text-xs font-semibold text-zinc-500"><span>Persamaan dasar</span><span>Pilihan ganda</span></div>
                    <div class="mt-5 rounded-2xl bg-gradient-to-br from-indigo-50 to-sky-50 p-4 sm:p-5"><p class="text-xs font-bold uppercase tracking-wide text-indigo-700">Pertanyaan</p><p class="mt-2 text-base font-bold leading-7 text-zinc-900">Jika 3x + 2 = 11, berapa nilai x?</p></div>
                    <div class="mt-5 grid gap-2 sm:grid-cols-2" data-demo-answer-group role="group" aria-label="Pilihan jawaban simulasi kuis">
                        @foreach ([['A', '3'], ['B', '4'], ['C', '2'], ['D', '5']] as [$letter, $answer])
                            <button type="button" data-demo-answer="{{ $letter }}" aria-pressed="false" class="demo-answer flex items-center gap-3 rounded-xl border border-zinc-200 p-3.5 text-left text-sm font-semibold text-zinc-700"><span class="answer-indicator flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-zinc-300 text-xs font-bold">{{ $letter }}</span>{{ $answer }}</button>
                        @endforeach
                    </div>
                    <div class="mt-5 flex flex-col gap-3 border-t border-zinc-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
                        <p data-demo-preview-result class="text-sm leading-6 text-zinc-600" aria-live="polite">Pilih jawaban, lalu periksa hasilnya.</p>
                        <button type="button" data-demo-action disabled class="shrink-0 rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-800 disabled:cursor-not-allowed disabled:bg-zinc-200 disabled:text-zinc-500">Periksa jawaban</button>
                    </div>
                </article>
                <div class="h3d-badge absolute -bottom-10 -left-5 hidden rounded-xl border border-amber-200 bg-white px-4 py-3 shadow-lg sm:block"><p class="text-xs font-semibold text-zinc-500">Untuk komunitas belajar</p><p class="text-sm font-bold text-amber-800">Siswa · Guru · Pengelola</p></div>
            </div>
        </div>
    </div>
</section>

@once
<style>
    .hero3d .h3d-stage { perspective: 1100px; }
    .hero3d .h3d-tilt {
        --rx: 0deg; --ry: 0deg;
        transform-style: preserve-3d;
        transform: rotateX(var(--rx)) rotateY(var(--ry));
        transition: transform .25s ease-out;
    }
    .hero3d .h3d-badge { transform: translateZ(45px); }

    /* Video latar + lapisan putih supaya teks tetap terbaca */
    .hero3d .h3d-video { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; pointer-events: none; }
    .hero3d .h3d-veil { position: absolute; inset: 0; pointer-events: none;
        background: linear-gradient(90deg, rgba(255,255,255,.86), rgba(255,255,255,.66) 55%, rgba(255,255,255,.35)); }
    @media (max-width: 1023px) { .hero3d .h3d-veil { background: rgba(255,255,255,.76); } }

    /* Lantai grid */
    .hero3d .h3d-floor { position: absolute; inset: auto 0 0; height: 45%; overflow: hidden; perspective: 420px; pointer-events: none;
        -webkit-mask-image: linear-gradient(transparent, #000); mask-image: linear-gradient(transparent, #000); }
    .hero3d .h3d-floor div { position: absolute; inset: -60% -50% 0; transform: rotateX(62deg); transform-origin: bottom; }
    .hero3d .h3d-floor div::before { content: ""; position: absolute; inset: -48px 0 0;
        background-image: linear-gradient(rgba(79,70,229,.16) 1px, transparent 1px), linear-gradient(90deg, rgba(79,70,229,.16) 1px, transparent 1px);
        background-size: 48px 48px; animation: h3d-floor 3s linear infinite; }

    /* Objek melayang */
    .hero3d .h3d-float { position: absolute; z-index: 10; pointer-events: none; perspective: 600px; animation: h3d-float 6s ease-in-out infinite; }
    .hero3d .h3d-cube-wrap { top: -38px; right: -14px; width: 56px; height: 56px; }
    .hero3d .h3d-cube { position: relative; width: 100%; height: 100%; transform-style: preserve-3d; animation: h3d-spin 14s linear infinite; }
    .hero3d .h3d-cube span { position: absolute; inset: 0; display: grid; place-items: center; border-radius: 10px; border: 1px solid rgba(255,255,255,.7);
        background: linear-gradient(135deg, rgba(99,102,241,.95), rgba(13,148,136,.95)); color: #fff; font-size: 24px; font-weight: 800; }
    .hero3d .h3d-cube span:nth-child(1) { transform: translateZ(28px); }
    .hero3d .h3d-cube span:nth-child(2) { transform: rotateY(90deg) translateZ(28px); }
    .hero3d .h3d-cube span:nth-child(3) { transform: rotateY(180deg) translateZ(28px); }
    .hero3d .h3d-cube span:nth-child(4) { transform: rotateY(-90deg) translateZ(28px); }
    .hero3d .h3d-cube span:nth-child(5) { transform: rotateX(90deg) translateZ(28px); }
    .hero3d .h3d-cube span:nth-child(6) { transform: rotateX(-90deg) translateZ(28px); }

    .hero3d .h3d-cap-wrap { top: -52px; left: -12px; width: 84px; height: 84px; animation-delay: -3s; }
    .hero3d .h3d-cap { position: relative; width: 100%; height: 100%; transform-style: preserve-3d; animation: h3d-sway 8s ease-in-out infinite; }
    .hero3d .h3d-cap i { position: absolute; display: block; }
    .hero3d .h3d-cap-top { inset: 14px; border-radius: 6px; background: linear-gradient(135deg, #4338ca, #1e1b4b); transform: rotateZ(45deg); }
    .hero3d .h3d-cap-base { left: 24px; top: 24px; width: 36px; height: 36px; border-radius: 50%; background: #312e81; transform: translateZ(-18px); box-shadow: 0 0 0 3px #3730a3; }
    .hero3d .h3d-cap-tassel { left: 41px; top: 41px; width: 36px; height: 3px; background: #f59e0b; transform-origin: left; transform: translateZ(3px) rotate(25deg); }
    .hero3d .h3d-cap-tassel::after { content: ""; position: absolute; right: -4px; top: -3px; width: 9px; height: 18px; border-radius: 3px; background: #f59e0b; }

    .hero3d .h3d-orbit { position: absolute; inset: 50% -28px auto; height: 260px; margin-top: -130px; pointer-events: none;
        border: 2px dashed rgba(99,102,241,.28); border-radius: 50%; transform: rotateX(72deg) rotateZ(-8deg); }
    .hero3d .h3d-orbit i { position: absolute; inset: 0; animation: h3d-orbit 10s linear infinite; }
    .hero3d .h3d-orbit i::after { content: ""; position: absolute; top: -7px; left: 50%; width: 14px; height: 14px; border-radius: 50%; background: #f59e0b; box-shadow: 0 0 16px #fbbf24; }

    /* Tombol, judul, animasi masuk */
    .hero3d .h3d-btn { box-shadow: 0 5px 0 #312e81, 0 14px 24px rgba(67,56,202,.25); transition: transform .15s, box-shadow .15s; }
    .hero3d .h3d-btn:hover { transform: translateY(-2px); box-shadow: 0 7px 0 #312e81, 0 18px 28px rgba(67,56,202,.28); }
    .hero3d .h3d-btn:active { transform: translateY(4px); box-shadow: 0 1px 0 #312e81; }
    .hero3d .h3d-shine { background-size: 200% auto; animation: h3d-shine 6s ease-in-out infinite alternate; }
    .hero3d .h3d-rise { animation: h3d-rise .7s cubic-bezier(.2,.7,.2,1) var(--d) both; }

    @keyframes h3d-floor { to { transform: translateY(48px); } }
    @keyframes h3d-float { 50% { translate: 0 -14px; } }
    @keyframes h3d-spin { from { transform: rotateX(-22deg) rotateY(0); } to { transform: rotateX(-22deg) rotateY(360deg); } }
    @keyframes h3d-sway { 0%, 100% { transform: rotateX(58deg) rotateZ(-22deg); } 50% { transform: rotateX(48deg) rotateZ(18deg); } }
    @keyframes h3d-orbit { to { transform: rotate(360deg); } }
    @keyframes h3d-shine { to { background-position: 100% center; } }
    @keyframes h3d-rise { from { opacity: 0; transform: translateY(22px); } }

    @media (max-width: 639px) {
        .hero3d .h3d-orbit { display: none; }
        .hero3d .h3d-cube-wrap { right: -6px; }
        .hero3d .h3d-cap-wrap { left: -8px; }
    }

    /* Jeda manual, di luar layar, dan preferensi gerak minimal */
    .hero3d.is-paused *, .hero3d.is-paused *::before, .hero3d.is-paused *::after,
    .hero3d.is-offscreen *, .hero3d.is-offscreen *::before, .hero3d.is-offscreen *::after { animation-play-state: paused !important; }
    @media (prefers-reduced-motion: reduce) {
        .hero3d *, .hero3d *::before, .hero3d *::after { animation: none !important; transition: none !important; }
        .hero3d .h3d-cube { transform: rotateX(-22deg) rotateY(-30deg); }
        .hero3d .h3d-cap { transform: rotateX(55deg) rotateZ(-10deg); }
        .hero3d .h3d-pause { display: none; }
    }
</style>

<script>
(() => {
    const init = () => document.querySelectorAll('[data-hero3d]').forEach((hero) => {
        const tilt = hero.querySelector('[data-hero3d-tilt]');
        const pause = hero.querySelector('[data-hero3d-pause]');
        const canTilt = matchMedia('(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)');
        const video = hero.querySelector('[data-hero3d-video]');
        const canPlay = matchMedia('(min-width: 768px) and (prefers-reduced-motion: no-preference)');
        let visible = true;
        const syncVideo = () => {
            if (!canPlay.matches || navigator.connection?.saveData || !visible || hero.classList.contains('is-paused')) return video.pause();
            if (!video.getAttribute('src')) video.src = video.dataset.src;
            video.muted = true;
            video.play().catch(() => {}); // jika autoplay diblokir, poster tetap tampil
        };
        canPlay.addEventListener('change', syncVideo);
        const flat = () => { tilt.style.setProperty('--rx', '0deg'); tilt.style.setProperty('--ry', '0deg'); };

        hero.addEventListener('pointermove', (e) => {
            // Kartu tetap datar saat dipakai, supaya jawaban mudah diklik
            if (!canTilt.matches || hero.classList.contains('is-paused') || tilt.matches(':hover, :focus-within')) return flat();
            const box = hero.getBoundingClientRect();
            const x = (e.clientX - box.left) / box.width - 0.5;
            const y = (e.clientY - box.top) / box.height - 0.5;
            tilt.style.setProperty('--ry', `${x * 12}deg`);
            tilt.style.setProperty('--rx', `${y * -9}deg`);
        });
        hero.addEventListener('pointerleave', flat);

        pause.addEventListener('click', () => {
            const paused = hero.classList.toggle('is-paused');
            pause.setAttribute('aria-pressed', paused);
            pause.textContent = paused ? 'Putar animasi' : 'Jeda animasi';
            flat();
            syncVideo();
        });

        new IntersectionObserver(([entry]) => {
            visible = entry.isIntersecting;
            hero.classList.toggle('is-offscreen', !visible);
            syncVideo();
        }).observe(hero);
    });

    document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', init) : init();
})();
</script>
@endonce