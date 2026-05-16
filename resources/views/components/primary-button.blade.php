 <button {{ $attributes->merge(['class' => 'glass-button inline-flex items-center px-4 py-2.5 border border-skyblue-300/50 text-sm font-semibold text-slate-900 uppercase tracking-wide shadow-lg hover:shadow-[0_10px_30px_rgba(14,165,233,0.4)] focus:outline-none focus:ring-2 focus:ring-skyblue-400/50 transition-all duration-200 hover:-translate-y-0.5 backdrop-blur-xl bg-white/90 hover:bg-white']) }}>
    {{ $slot }}
</button>
