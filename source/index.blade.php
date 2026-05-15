---
bg_image: '/assets/img/layout_bg.jpg'
body_class: 'bg-black/50 bg-blend-multiply backdrop-blur-[3px]'
---

@extends('_layouts.landing')

@section('body')
<section id="landing-page-container"
    class="relative w-full border-10 border-[var(--text)]/80 h-screen max-w-[1400px] mx-auto"
x-data="landingCycle({{ json_encode($page->landing) }})"
    @keydown.arrow-left="previousUnit()"
    @keydown.arrow-right="nextUnit()"
    tabindex="0"
>

    <!-- Image Container - Fixed positioning -->
    <div id="landing-image-container" class="absolute inset-0 w-full h-full pointer-events-none z-0 max-w-[1400px] mx-auto left-1/2 -translate-x-1/2">        
        <template x-for="(unit, index) in units" :key="index">
            <img
                :src="unit.image"
                :alt="unit.label"
                :style="unit.style"
                class="absolute w-full h-full object-cover transition-opacity duration-200"
                :class="currentIndex === index ? 'opacity-100' : 'opacity-0 pointer-events-none'"
                :aria-hidden="currentIndex !== index"
            />
        </template>
    </div>

    <!-- Nav Container - Absolute positioned items -->
    <div id="landing-nav-container" class="relative z-10 w-full h-full">
        
        <!-- Lockup - Top Left -->
        <div class="absolute left-1/2 -translate-x-1/2 pt-9">
            @include('_partials.lockup')
        </div>

        <!-- Navigation Links - Bottom Right -->
<div class="absolute mx-auto left-1/2 -translate-x-1/2 bottom-9">
    <div class="px-4 py-2 rounded-full bg-white/15 backdrop-blur-[9px] shadow-lg shadow-black/30 border border-white/10">
        <ol class="flex flex-row gap-4 text-sm lg:text-base font-medium font-title tracking-wider uppercase">
            <template x-for="(unit, index) in units" :key="index">
                <li>
                    <a 
                        :href="unit.route"
                        @mouseenter="pauseCycle(); currentIndex = Number(this.getAttribute('data-unit-index'))"
                        @mouseleave="resumeCycle()"
                        :data-unit-index="index"
                        class="transition-opacity duration-200"
                        :class="currentIndex === index ? 'opacity-40' : 'opacity-85 hover:opacity-100 underline underline-offset-4 underline-[var(--link-)]'"
                        x-text="unit.label"
                    ></a>
                </li>
            </template>
        </ol>
    </div>
</div>

</section>
@endsection

@push('scripts')
<script>
    function landingCycle(units) {
        return {
            units: units,
            currentIndex: 0,
            cycleInterval: null,
            isHovered: false,
            cycleDelay: 3000,

            init() {
                this.startCycle();
                this.$el.focus();
            },

            startCycle() {
                this.cycleInterval = setInterval(() => {
                    this.nextUnit();
                }, this.cycleDelay);
            },

            pauseCycle() {
                clearInterval(this.cycleInterval);
            },

            resumeCycle() {
                this.startCycle();
            },

            goToUnit(index) {
                this.currentIndex = index;
            },

            nextUnit() {
                this.currentIndex = (this.currentIndex + 1) % this.units.length;
            },

            previousUnit() {
                this.currentIndex = (this.currentIndex - 1 + this.units.length) % this.units.length;
            },
        };
    }
</script>
@endpush