import{a as e,i as t,l as n,n as r,o as i,r as a,t as o}from"./leaflet-src.js";var s={ATTRIBUTE:1,CHILD:2,PROPERTY:3,BOOLEAN_ATTRIBUTE:4,EVENT:5,ELEMENT:6},c=e=>(...t)=>({_$litDirective$:e,values:t}),l=class{constructor(e){}get _$AU(){return this._$AM._$AU}_$AT(e,t,n){this._$Ct=e,this._$AM=t,this._$Ci=n}_$AS(e,t){return this.update(e,t)}update(e,t){return this.render(...t)}},u={},d=c(class extends l{constructor(){super(...arguments),this.ot=u}render(e,t){return t()}update(e,[n,r]){if(Array.isArray(n)){if(Array.isArray(this.ot)&&this.ot.length===n.length&&n.every((e,t)=>e===this.ot[t]))return t}else if(this.ot===n)return t;return this.ot=Array.isArray(n)?Array.from(n):n,this.render(n,r)}}),f=class extends l{constructor(e){if(super(e),this.it=a,e.type!==s.CHILD)throw Error(this.constructor.directiveName+`() can only be used in child bindings`)}render(e){if(e===a||e==null)return this._t=void 0,this.it=e;if(e===t)return e;if(typeof e!=`string`)throw Error(this.constructor.directiveName+`() called with a non-string value`);if(e===this.it)return this._t;this.it=e;let n=[e];return n.raw=n,this._t={_$litType$:this.constructor.resultType,strings:n,values:[]}}};f.directiveName=`unsafeHTML`,f.resultType=1;var p=c(f),m={"magnifying-glass":e`${p(`<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
`)}`,"arrows-pointing-out":e`${p(`<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
`)}`,"arrows-pointing-in":e`${p(`<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><path d="M4 14h6v6M20 10h-6V4M14 10l7-7M10 14l-7 7"/></svg>
`)}`,"map-pin":e`${p(`<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/><line x1="12" y1="2" x2="12" y2="5"/><line x1="12" y1="19" x2="12" y2="22"/><line x1="2" y1="12" x2="5" y2="12"/><line x1="19" y1="12" x2="22" y2="12"/></svg>
`)}`,"squares-2x2":e`${p(`<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
`)}`,plus:e`${p(`<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
`)}`,minus:e`${p(`<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><line x1="5" y1="12" x2="19" y2="12"/></svg>
`)}`,"x-mark":e`${p(`<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
</svg>
`)}`,"light-bulb":e`${p(`<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" width="24" height="24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 0 0 1.5-.189m-1.5.189a6.01 6.01 0 0 1-1.5-.189m3.75 7.478a12.06 12.06 0 0 1-4.5 0m3.75 2.383a14.406 14.406 0 0 1-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 1 0-7.517 0c.85.493 1.509 1.333 1.509 2.316V18"/>
</svg>
`)}`,trash:e`${p(`<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" width="24" height="24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
</svg>
`)}`,wrench:e`${p(`<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" width="24" height="24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75a4.5 4.5 0 0 1-4.884 4.484c-1.076-.091-2.264.071-2.95.904l-7.152 8.684a2.548 2.548 0 1 1-3.586-3.586l8.684-7.152c.833-.686.995-1.874.904-2.95a4.5 4.5 0 0 1 6.336-4.486l-3.276 3.276a3.004 3.004 0 0 0 2.25 2.25l3.276-3.276c.256.565.398 1.192.398 1.852Z"/>
  <path stroke-linecap="round" stroke-linejoin="round" d="M4.867 19.125h.008v.008h-.008v-.008Z"/>
</svg>
`)}`,sparkles:e`${p(`<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z"/>
</svg>
`)}`,"archive-box":e`${p(`<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" width="24" height="24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/>
</svg>
`)}`,"building-office":e`${p(`<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
</svg>
`)}`,"globe-alt":e`${p(`<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418"/>
</svg>
`)}`,truck:e`${p(`<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
</svg>
`)}`,"shield-check":e`${p(`<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
</svg>
`)}`,"document-text":e`${p(`<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
</svg>
`)}`,"question-mark-circle":e`${p(`<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z"/>
</svg>
`)}`};function h(t){return m[t]??e``}var g=i`
    :host {
        display: block;
        width: 100%;
        --mp-z-index: 10;
        --mp-overlay-z-index: 1000;
        --mp-fullscreen-z-index: 999999;
    }

    .map-container {
        position: relative;
        width: 100%;
        height: var(--map-height, 400px);
        border-radius: 0.5rem;
        overflow: hidden;
        border: 1px solid #d1d5db;
        background: #f3f4f6;
        z-index: var(--mp-z-index);
    }

    .map-container.is-fullscreen {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        z-index: var(--mp-fullscreen-z-index, 999999) !important;
        border-radius: 0 !important;
    }

    .map-container:fullscreen {
        width: 100vw !important;
        height: 100vh !important;
        border-radius: 0 !important;
    }

    .map-picker-leaflet-pane {
        width: 100%;
        height: 100%;
        z-index: 1;
        background: #e5e7eb;
        opacity: 1;
    }

    /* Ritaglio solo i tile Leaflet: search/controlli restano sibling fuori dal clipping. */
    .map-picker-viewport {
        position: absolute;
        inset: 0;
        overflow: hidden;
        border-radius: inherit;
        z-index: 0;
    }

    .map-picker-leaflet-pane .leaflet-container,
    .map-picker-leaflet-pane .leaflet-pane,
    .map-picker-leaflet-pane .leaflet-layer,
    .map-picker-leaflet-pane .leaflet-tile,
    .map-picker-leaflet-pane .leaflet-tile-pane {
        opacity: 1 !important;
        filter: none !important;
    }

    .layer-controls-overlay {
        position: absolute;
        top: 1rem;
        left: 1rem;
        z-index: 3001 !important;
        display: flex !important;
        flex-direction: column;
        gap: 0.75rem;
        opacity: 1 !important;
        visibility: visible !important;
        /* Contenitore trasparente: se catturasse i tocchi (larghezza = la riga di stato, 15rem) su un telefono lascerebbe
           il 13% della mappa utilizzabile e il trascinamento farebbe scorrere la pagina. Solo i controlli sono interattivi. */
        pointer-events: none !important;
    }

    .layer-controls-overlay .ctrl-btn,
    .layer-controls-overlay .search-box,
    .layer-controls-overlay button,
    .layer-controls-overlay input,
    .layer-controls-overlay a,
    .layer-controls-overlay [role="listbox"] {
        pointer-events: auto !important;
    }

    /* In basso, largo quanto la mappa e scorrevole: le istruzioni (fino a ~40 parole) restano leggibili anche a 320 px. */
    .map-control-status {
        position: absolute;
        left: .5rem;
        right: .5rem;
        bottom: .5rem;
        z-index: 3001;
        max-width: 34rem;
        max-height: min(62%, 20rem);
        overflow-y: auto;
        overscroll-behavior: contain;
        pointer-events: auto;
        margin: 0;
        padding: .6rem .75rem;
        border-radius: .5rem;
        background: #fff;
        color: #17324d;
        /* Il font della pagina (Titillium Web, criterio Comuni C.SE.1.3 / C.SI.1.1), non quello di sistema. */
        font-family: inherit;
        font-size: .875rem;
        font-weight: 400;
        line-height: 1.4;
        box-shadow: 0 4px 14px rgba(23, 50, 77, .2);
        display: flex;
        align-items: flex-start;
        gap: .5rem;
    }

    .map-control-status__close {
        flex: none;
        width: 2.75rem;
        height: 2.75rem;
        margin: -.5rem -.6rem -.5rem 0;
        border: 0;
        border-radius: .5rem;
        background: transparent;
        color: #17324d;
        font-size: 1.5rem;
        line-height: 1;
        cursor: pointer;
    }

    .map-control-status__close:focus-visible {
        outline: 3px solid #ffbf47;
    }

    /* Area aria-live sempre nel DOM (gli screen reader annunciano solo il testo che cambia in un'area gia' presente): vuota non si vede. */
    .map-control-status:empty {
        display: none;
    }

    .ctrl-btn {
        width: 2.75rem;
        height: 2.75rem;
        background: #ffffff;
        border: 1px solid #94a3b8;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #17324d;
        box-shadow: 0 8px 18px rgba(23, 50, 77, 0.22);
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        padding: 0;
        opacity: 1 !important;
        visibility: visible !important;
        position: relative;
        z-index: 3002;
    }

    /* Pagine ospiti con un reset su button (es. body:has(.page-content[data-dc]) button, specificita' 0,2,2: sfondo trasparente,
       bordo 0, raggio 0) lasciavano i pulsanti senza sfondo sopra la mappa. Il picker e' in light DOM e le regole del tema li' sono
       spente dal plugin PostCSS: lo sfondo lo garantisce il componente, con specificita' 0,3,0 e senza !important. */
    .map-container .ctrl-btn.ctrl-btn {
        background: #ffffff;
        border: 1px solid #94a3b8;
        border-radius: 0.5rem;
    }

    .ctrl-btn:hover {
        background: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        color: #2563eb;
    }

    .ctrl-btn svg {
        width: 1.25rem !important;
        height: 1.25rem !important;
    }

    /* Fallback emoji/text solo se il pulsante non ha ancora un <svg> (icons da ?raw). */
    .ctrl-btn .ctrl-fallback {
        display: none !important;
        font-size: 1rem;
        font-weight: 700;
        line-height: 1;
    }

    .ctrl-btn:not(:has(svg)) .ctrl-fallback {
        display: inline-block !important;
    }

    .ctrl-btn svg {
        display: block;
    }

    .search-box {
        position: absolute;
        top: 1rem;
        right: 1rem;
        /* Sopra overlay controlli (3001) e overlay loading (2000), sotto fullscreen chrome */
        z-index: 3200 !important;
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.9);
        padding: 0.5rem;
        border-radius: 1rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(8px);
        max-width: 300px;
        width: min(300px, calc(100% - 5rem));
        align-items: center;
    }

    .search-box input {
        flex: 1;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
        width: 100%;
        min-width: 0;
        outline: none;
        color: #17324d;
        background: #ffffff;
        line-height: 1.25rem;
    }

    .search-box .ctrl-btn {
        flex: 0 0 auto;
        width: 2.75rem;
        min-width: 2.75rem;
        height: 2.75rem;
    }

    .search-box .ctrl-btn svg {
        display: block;
        width: 1.25rem !important;
        height: 1.25rem !important;
        flex: 0 0 auto;
    }

    .geo-address-search-results {
        flex: 0 0 100%;
        max-height: 12rem;
        margin: 0;
        padding: 0.25rem 0;
        overflow: auto;
        list-style: none;
        border: 1px solid #d1d5db;
        border-radius: 0.75rem;
        background: #ffffff;
        color: #17324d;
        box-shadow: 0 10px 24px rgba(23, 50, 77, 0.16);
    }

    .geo-address-search-results li {
        padding: 0.55rem 0.75rem;
        cursor: pointer;
        font-size: 0.8125rem;
        line-height: 1.25;
    }

    .geo-address-search-results li:hover,
    .geo-address-search-results li:focus-visible {
        background: #eef6ff;
        color: #0050a4;
        outline: none;
    }

    html.geo-map-fullscreen-active,
    html.geo-map-fullscreen-active body {
        overflow: hidden !important;
    }

    .map-container.is-fullscreen .layer-controls-overlay,
    .map-container.is-fullscreen .search-box {
        z-index: 3002 !important;
    }

    .loading-overlay {
        position: absolute;
        inset: 0;
        background: rgba(255, 255, 255, 0.7);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 2000;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.3s;
    }

    .loading-overlay.active {
        display: flex;
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .spinner {
        width: 2.5rem;
        height: 2.5rem;
        border: 4px solid #e5e7eb;
        border-top-color: #2563eb;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .leaflet-container {
        font-family: inherit;
    }

    .leaflet-marker-icon.map-picker-marker {
        background: transparent;
        border: 0;
    }

    .map-picker-marker,
    .map-picker-marker__inner {
        display: block;
        width: 44px;
        height: 56px;
        filter: drop-shadow(0 4px 8px rgba(15, 23, 42, 0.32));
    }

    .map-picker-marker svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    /* Cluster Circle - farmshops.eu style (no transform hover: fa "scappare" dal anchor Leaflet) */
    .circle, .geo-cluster-circle {
        color: #17324d;
        border: 3px solid #007a52;
        background: #ffffff;
        border-radius: 50%;
        width: 80px;
        height: 80px;
        font-family: 'Titillium Web', sans-serif;
        font-weight: 700;
        font-size: 18px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
    }
    .circle:hover, .geo-cluster-circle:hover {
        box-shadow: 0 6px 16px rgba(0,0,0,0.22);
    }
    .circle strong, .geo-cluster-circle strong {
        line-height: 1;
    }

    .circle-dots, .geo-cluster-type-icons {
        display: flex;
        gap: 3px;
        justify-content: center;
        flex-wrap: wrap;
        max-width: 80%;
        margin-top: 4px;
    }

    .geo-cluster-type-icons svg,
    .geo-cluster-type-icons img,
    .geo-cluster-type-dot {
        display: block !important;
        width: 14px !important;
        height: 14px !important;
        max-width: 14px !important;
        max-height: 14px !important;
        min-width: 14px !important;
        min-height: 14px !important;
        flex: 0 0 auto !important;
        object-fit: contain;
    }

    .geo-cluster-type-tile {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        border-radius: 5px;
        background: #fff;
        border: 1px solid #d9e2f0;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.12);
        flex: 0 0 auto;
    }

    .geo-cluster-type-tile img {
        width: 14px !important;
        height: 14px !important;
        filter: none !important;
        opacity: 1 !important;
    }

    .geo-map-legend {
        background: #fff;
        padding: 8px 12px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        font-size: 13px;
        line-height: 1.4;
        max-height: min(220px, 40vh);
        overflow-y: auto;
        pointer-events: auto;
    }

    .geo-map-legend-title {
        display: block;
        margin-bottom: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #5c6f82;
    }

    .geo-map-legend-items {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .geo-map-legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .geo-map-legend-color {
        display: inline-block;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        flex-shrink: 0;
        border: 1px solid rgba(0, 0, 0, 0.08);
    }

    .geo-map-legend-label {
        font-size: 12px;
        color: #17324d;
        line-height: 1.2;
    }

    /* Leaflet cluster wrapper — anchor stabile, no transform */
    .leaflet-marker-icon.geo-cluster-wrapper {
        background: transparent !important;
        border: none !important;
    }
    .leaflet-marker-icon.geo-cluster-wrapper > div {
        transform-origin: center center;
    }

    /* Popup - farmshops.eu structure */
    .leaflet-popup-content-wrapper {
        padding: 0;
        overflow: hidden;
        border-radius: 0.75rem;
    }

    .leaflet-popup-content {
        margin: 0;
        width: 100% !important;
    }

    .geo-popup-header {
        background: #4ca7ce;
        padding: 0.75rem 2.5rem 0.75rem 1rem;
        color: #fff;
    }

    .geo-popup-header h1 {
        font-size: 1.1rem;
        margin: 0;
        color: #fff;
        font-weight: 700;
        line-height: 1.2;
    }

    .geo-popup-body {
        padding: 1rem;
        font-size: 0.875rem;
        color: #1e293b;
    }

    .geo-popup-section {
        margin-bottom: 1rem;
    }

    .geo-popup-section:last-child {
        margin-bottom: 0;
    }

    .geo-popup-label {
        font-weight: 700;
        display: block;
        margin-bottom: 0.25rem;
        color: #4ca7ce;
    }

    .geo-popup-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .geo-popup-footer {
        padding: 0.75rem 1rem;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .geo-popup-btn {
        display: inline-block;
        padding: 0.5rem 1rem;
        background: #4ca7ce;
        color: #fff !important;
        border-radius: 0.5rem;
        text-decoration: none !important;
        font-weight: 600;
        font-size: 0.75rem;
        transition: all 0.2s;
    }

    .geo-popup-btn:hover {
        background: #3a8fb3;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
`.cssText;h(`plus`),h(`minus`),h(`arrows-pointing-out`),h(`arrows-pointing-in`),h(`map-pin`),h(`squares-2x2`),h(`map-pin`);var _=32;function v(e){let t=String(e||``).trim();return t===``||!t.startsWith(`/`)||/["'<>]/.test(t)?null:t}function ee(e,t=_,n={}){let r=v(e);if(!r)return``;let i=Number(t)||_;return`<img src="${r}" alt="" class="geo-map-marker-glyph geo-map-marker-glyph--img" width="${i}" height="${i}" loading="lazy" decoding="async" style="width:${i}px;height:${i}px;max-width:${i}px;max-height:${i}px;${n.monochrome===!0?`filter:brightness(0) saturate(100%);opacity:0.88;`:``}" />`}var y=/^#[0-9a-f]{3}([0-9a-f]{3})?$/i,b=44,x=44,te=x,S=22,ne=3,C=`#0057b8`,re=`M12 2C8.69 2 6 4.69 6 8c0 5.25 6 10 6 10s6-4.75 6-10c0-3.31-2.69-6-6-6zm0 8.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z`;function ie(e,t=C){return y.test(String(e||``))?e:t}function ae(e){return`<span class="geo-map-marker-designcomuni__initial" aria-hidden="true">${String(e||`?`).trim().charAt(0).toUpperCase()||`?`}</span>`}function oe(e,t=C,n=null,r=``){let i=ie(t,C),a=ee(n,S,{monochrome:!0}),o=!a&&!n,s=a||o?``:ae(r),c=o?`<svg class="geo-map-marker-designcomuni__glyph-svg" aria-hidden="true" width="${S}" height="${S}" viewBox="0 0 24 24"><path fill="currentColor" d="${re}"></path></svg>`:``;return e.divIcon({html:`<div class="geo-map-marker-designcomuni" style="--marker-color:${i}" role="img" aria-label="Marker posizione segnalazione" aria-hidden="true">
            <div class="geo-map-marker-designcomuni__circle">
                <div class="geo-map-marker-designcomuni__icon">${a}${c}${s}</div>
            </div>
        </div>`,className:`geo-map-marker-wrapper geo-map-marker-wrapper--designcomuni`,iconSize:[b,te],iconAnchor:[b/2,x/2],popupAnchor:[0,-22]})}var se=`
    .geo-map-marker-wrapper--designcomuni {
        background: transparent !important;
        border: none !important;
    }
    .geo-map-marker-designcomuni {
        position: relative;
        width: ${b}px;
        height: ${te}px;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3)) drop-shadow(0 4px 8px rgba(0,0,0,0.15));
        transition: transform 0.15s ease, filter 0.15s ease, box-shadow 0.15s ease;
    }
    @media (prefers-reduced-motion: reduce) {
        .geo-map-marker-designcomuni { transition: none !important; }
    }
    .geo-map-marker-designcomuni__circle {
        width: ${x}px;
        height: ${x}px;
        border-radius: 50%;
        background: var(--marker-color, ${C});
        border: ${ne}px solid #fff;
        box-shadow:
            0 0 0 1px color-mix(in srgb, var(--marker-color, ${C}) 30%, transparent),
            inset 0 1px 0 rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: box-shadow 0.15s ease, filter 0.15s ease;
    }
    .geo-map-marker-designcomuni__icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: ${S}px;
        height: ${S}px;
        color: #fff;
        filter: brightness(0) invert(1);
    }
    .geo-map-marker-designcomuni__glyph-svg {
        display: block;
        width: 100%;
        height: 100%;
    }
    .geo-map-marker-designcomuni__initial {
        font-size: 1rem;
        font-weight: 800;
        line-height: 1;
        color: #fff;
        font-family: 'Titillium Web', system-ui, sans-serif;
    }

    /* Hover */
    .leaflet-marker-icon.geo-map-marker-wrapper--designcomuni:hover .geo-map-marker-designcomuni {
        transform: scale(1.1);
        filter: drop-shadow(0 4px 8px rgba(0,0,0,0.35)) drop-shadow(0 8px 16px rgba(0,0,0,0.2));
    }
    @media (prefers-reduced-motion: reduce) {
        .leaflet-marker-icon.geo-map-marker-wrapper--designcomuni:hover .geo-map-marker-designcomuni {
            transform: none;
        }
    }

    /* Focus-visible (WCAG 2.1 AA) */
    .leaflet-marker-icon.geo-map-marker-wrapper--designcomuni:focus-visible {
        outline: none;
    }
    .leaflet-marker-icon.geo-map-marker-wrapper--designcomuni:focus-visible .geo-map-marker-designcomuni__circle {
        box-shadow:
            0 0 0 3px #fff,
            0 0 0 5px var(--marker-color, ${C}),
            0 0 12px rgba(0,0,0,0.2),
            inset 0 1px 0 rgba(255,255,255,0.3);
    }

    /* Dragging */
    .leaflet-marker-icon.geo-map-marker-wrapper--designcomuni.leaflet-marker-draggable.dragging .geo-map-marker-designcomuni {
        z-index: 1000;
        filter: drop-shadow(0 6px 12px rgba(0,0,0,0.4)) drop-shadow(0 12px 24px rgba(0,0,0,0.25));
    }

    /* Active/Selected pulse */
    .geo-map-marker-designcomuni--active .geo-map-marker-designcomuni__circle {
        animation: marker-pulse 2s ease-in-out infinite;
        box-shadow:
            0 0 0 3px #fff,
            0 0 0 6px var(--marker-color, ${C});
    }
    @keyframes marker-pulse {
        0%, 100% { box-shadow: 0 0 0 3px #fff, 0 0 0 6px var(--marker-color); }
        50% { box-shadow: 0 0 0 3px #fff, 0 0 0 10px color-mix(in srgb, var(--marker-color) 40%, transparent); }
    }
    @media (prefers-reduced-motion: reduce) {
        .geo-map-marker-designcomuni--active .geo-map-marker-designcomuni__circle {
            animation: none;
            box-shadow: 0 0 0 3px #fff, 0 0 0 6px var(--marker-color);
        }
    }

    /* Dark mode adjustments */
    @media (prefers-color-scheme: dark) {
        .geo-map-marker-designcomuni {
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.5)) drop-shadow(0 4px 8px rgba(0,0,0,0.3));
        }
        .leaflet-marker-icon.geo-map-marker-wrapper--designcomuni:focus-visible .geo-map-marker-designcomuni__circle {
            box-shadow:
                0 0 0 3px #fff,
                0 0 0 5px #4d9fff,
                0 0 12px rgba(0,0,0,0.4);
        }
    }

    /* Responsive by zoom (toggled via JS) */
    .geo-map-marker-designcomuni--zoom-low { width: 32px; height: 32px; }
    .geo-map-marker-designcomuni--zoom-low .geo-map-marker-designcomuni__circle { width: 32px; height: 32px; }
    .geo-map-marker-designcomuni--zoom-low .geo-map-marker-designcomuni__icon { width: 16px; height: 16px; }
    .geo-map-marker-designcomuni--zoom-high { width: 48px; height: 48px; }
    .geo-map-marker-designcomuni--zoom-high .geo-map-marker-designcomuni__circle { width: 48px; height: 48px; }
    .geo-map-marker-designcomuni--zoom-high .geo-map-marker-designcomuni__icon { width: 24px; height: 24px; }
`,w={it:{fullscreen:`Schermo intero`,close_fullscreen:`Esci da schermo intero`,use_location:`Usa la mia posizione`,switch_layer:`Cambia layer`,zoom_in:`Aumenta zoom`,zoom_out:`Diminuisci zoom`,search:`Cerca`,search_placeholder:`Cerca indirizzo...`,close_search:`Chiudi ricerca`,close_status:`Chiudi il messaggio`,legend_title:`Stati segnalazione`,geo_unsupported:`Geolocalizzazione non disponibile su questo browser.`,location_unavailable:`Non riesco a leggere la tua posizione da questo dispositivo. Cerca un indirizzo o tocca la mappa.`,location_approximate:`Posizione approssimativa (circa :meters m): sposta il segnaposto sul punto esatto.`,location_off:`Il telefono non trova la posizione: attiva la localizzazione (Android: Impostazioni › Posizione; iPhone: Impostazioni › Privacy e sicurezza › Localizzazione) e riprova. Oppure tocca la mappa.`,location_timeout:`La posizione non arriva (succede al chiuso): riprova vicino a una finestra, oppure tocca la mappa.`,location_in_app:`Sei nel browser interno di un'app (Facebook, Instagram…), che spesso non legge la posizione: apri la pagina in Safari o Chrome dal menu dell'app, oppure tocca la mappa.`,location_blocked_app:`La posizione è bloccata per l'app: riattivala nelle impostazioni del telefono, alla voce di questa app, e riprova. Oppure tocca la mappa.`,geo_failed:`Non è stato possibile rilevare la posizione. Riprova.`,geo_denied:`Consenti l’accesso alla posizione nel browser e riprova.`,geo_blocked:`Posizione non permessa. Attiva la localizzazione del telefono e consentila al sito (Android: icona a sinistra dell'indirizzo › Autorizzazioni; iPhone: Impostazioni › Privacy e sicurezza › Localizzazione, voce dei siti web di Safari), poi riprova. Oppure tocca la mappa.`},en:{fullscreen:`Fullscreen`,close_fullscreen:`Exit fullscreen`,use_location:`Use my location`,switch_layer:`Change layer`,zoom_in:`Zoom in`,zoom_out:`Zoom out`,search:`Search`,search_placeholder:`Search address...`,close_search:`Close search`,close_status:`Close message`,legend_title:`Report statuses`,geo_unsupported:`Geolocation is not available in this browser.`,location_unavailable:`I can't read your location from this device. Search for an address or tap the map.`,location_approximate:`Approximate location (about :meters m): move the pin to the exact spot.`,location_off:`Your phone can't find its location: turn location on (Android: Settings › Location; iPhone: Settings › Privacy & Security › Location Services) and try again. Or tap the map.`,location_timeout:`Your location isn't arriving (this happens indoors): try again near a window, or tap the map.`,location_in_app:`You're in an app's built-in browser (Facebook, Instagram…), which often can't read your location: open the page in Safari or Chrome from the app menu, or tap the map.`,location_blocked_app:`Location is blocked for the app: turn it back on in your phone settings for this app and try again. Or tap the map.`,geo_failed:`Could not detect your location. Please try again.`,geo_denied:`Allow location access in your browser and try again.`,geo_blocked:`Location isn't allowed. Turn on your phone's location and allow it for this site (Android: the icon left of the address › Permissions; iPhone: Settings › Privacy & Security › Location Services, Safari Websites), then try again. Or tap the map.`},de:{fullscreen:`Vollbild`,close_fullscreen:`Vollbild beenden`,use_location:`Meinen Standort verwenden`,switch_layer:`Ebene wechseln`,zoom_in:`Vergrößern`,zoom_out:`Verkleinern`,search:`Suchen`,search_placeholder:`Adresse suchen...`,close_search:`Suche schließen`,close_status:`Meldung schließen`,legend_title:`Status der Meldungen`,geo_unsupported:`Die Standortbestimmung ist in diesem Browser nicht verfügbar.`,location_unavailable:`Ich kann Ihren Standort von diesem Gerät nicht lesen. Suchen Sie eine Adresse oder tippen Sie auf die Karte.`,location_approximate:`Ungefährer Standort (etwa :meters m): Verschieben Sie die Markierung auf die genaue Stelle.`,location_off:`Ihr Telefon findet den Standort nicht: Schalten Sie die Standortermittlung ein (Android: Einstellungen › Standort; iPhone: Einstellungen › Datenschutz & Sicherheit › Ortungsdienste) und versuchen Sie es erneut. Oder tippen Sie auf die Karte.`,location_timeout:`Der Standort kommt nicht an (das passiert in Gebäuden): Versuchen Sie es in Fensternähe erneut oder tippen Sie auf die Karte.`,location_in_app:`Sie sind im internen Browser einer App (Facebook, Instagram…), der den Standort oft nicht lesen kann: Öffnen Sie die Seite über das App-Menü in Safari oder Chrome, oder tippen Sie auf die Karte.`,location_blocked_app:`Der Standort ist für die App blockiert: Aktivieren Sie ihn in den Telefoneinstellungen für diese App und versuchen Sie es erneut. Oder tippen Sie auf die Karte.`,geo_failed:`Der Standort konnte nicht ermittelt werden. Bitte versuchen Sie es erneut.`,geo_denied:`Erlauben Sie den Zugriff auf den Standort im Browser und versuchen Sie es erneut.`,geo_blocked:`Standort nicht erlaubt. Schalten Sie die Standortermittlung des Telefons ein und erlauben Sie sie dieser Website (Android: Symbol links neben der Adresse › Berechtigungen; iPhone: Einstellungen › Datenschutz & Sicherheit › Ortungsdienste, Safari-Websites) und versuchen Sie es erneut. Oder tippen Sie auf die Karte.`},es:{fullscreen:`Pantalla completa`,close_fullscreen:`Salir de pantalla completa`,use_location:`Usar mi ubicación`,switch_layer:`Cambiar capa`,zoom_in:`Acercar`,zoom_out:`Alejar`,search:`Buscar`,search_placeholder:`Buscar dirección...`,close_search:`Cerrar búsqueda`,close_status:`Cerrar mensaje`,legend_title:`Estados de las incidencias`,geo_unsupported:`La geolocalización no está disponible en este navegador.`,location_unavailable:`No puedo leer tu ubicación desde este dispositivo. Busca una dirección o toca el mapa.`,location_approximate:`Ubicación aproximada (unos :meters m): mueve el marcador al punto exacto.`,location_off:`Tu teléfono no encuentra la ubicación: activa la localización (Android: Ajustes › Ubicación; iPhone: Ajustes › Privacidad y seguridad › Localización) y vuelve a intentarlo. O toca el mapa.`,location_timeout:`La ubicación no llega (pasa en interiores): vuelve a intentarlo cerca de una ventana o toca el mapa.`,location_in_app:`Estás en el navegador interno de una app (Facebook, Instagram…), que a menudo no lee la ubicación: abre la página en Safari o Chrome desde el menú de la app, o toca el mapa.`,location_blocked_app:`La ubicación está bloqueada para la app: vuelve a activarla en los ajustes del teléfono para esta app e inténtalo de nuevo. O toca el mapa.`,geo_failed:`No se pudo detectar tu ubicación. Inténtalo de nuevo.`,geo_denied:`Permite el acceso a la ubicación en el navegador e inténtalo de nuevo.`,geo_blocked:`Ubicación no permitida. Activa la localización del teléfono y permítela a este sitio (Android: el icono a la izquierda de la dirección › Permisos; iPhone: Ajustes › Privacidad y seguridad › Localización, Sitios web de Safari) y vuelve a intentarlo. O toca el mapa.`}};function T(){return{...w[(document.documentElement.lang||`it`).slice(0,2).toLowerCase()]??w.it}}function E(e,t=[0]){typeof e._refreshMapSize==`function`?e._refreshMapSize(t):t.forEach(t=>{setTimeout(()=>e._map?.invalidateSize(),t)})}function ce(t){let n=t.labels||{},r=!t.isFullscreen,i=r?n.fullscreen||`Fullscreen`:n.close_fullscreen||`Chiudi`;return e`
        <button class="ctrl-btn" type="button"
            @click=${()=>le(t)}
            aria-label="${i}"
            title="${i}">
            ${h(r?`arrows-pointing-out`:`arrows-pointing-in`)}
        </button>
    `}async function le(e){let t=de(e),n=!e.isFullscreen;if(t){if(n){if(e._previousBodyOverflow=document.body.style.overflow||``,e._previousHtmlOverflow=document.documentElement.style.overflow||``,document.documentElement.classList.add(`geo-map-fullscreen-active`),document.body.style.overflow=`hidden`,document.documentElement.style.overflow=`hidden`,t.requestFullscreen&&!document.fullscreenElement)try{await t.requestFullscreen()}catch{D(e)}}else{if(document.fullscreenElement&&document.exitFullscreen)try{await document.exitFullscreen()}catch{}D(e)}e.isFullscreen=n,e.requestUpdate?.(),e.dispatchEvent(new CustomEvent(`fullscreen-changed`,{detail:{isFullscreen:e.isFullscreen},bubbles:!0,composed:!0})),E(e,[0,160,380,700])}}function ue(e){let t=de(e),n=document.fullscreenElement===t;(!document.fullscreenElement||n)&&(e.isFullscreen!==n&&(e.isFullscreen=n,e.requestUpdate?.()),n||D(e),E(e,[0,160,380]))}function de(e){return e.renderRoot?.querySelector?.(`.map-container`)||e.querySelector?.(`.map-container`)||null}function D(e){document.documentElement.classList.remove(`geo-map-fullscreen-active`),document.body.style.overflow=e._previousBodyOverflow||``,document.documentElement.style.overflow=e._previousHtmlOverflow||``}function O(e){e._map&&(e._map.zoomIn(),E(e,[150]))}function k(e){e._map&&(e._map.zoomOut(),E(e,[150]))}function fe(t){let n=t.labels||{};return e`
        <button class="ctrl-btn" type="button"
            @click=${()=>O(t)}
            aria-label="${n.zoom_in||`Zoom In`}"
            title="${n.zoom_in||`Zoom In`}">
            ${h(`plus`)}
        </button>
    `}function pe(t){let n=t.labels||{};return e`
        <button class="ctrl-btn" type="button"
            @click=${()=>k(t)}
            aria-label="${n.zoom_out||`Zoom Out`}"
            title="${n.zoom_out||`Zoom Out`}">
            ${h(`minus`)}
        </button>
    `}function A(t){return e`${fe(t)}${pe(t)}`}var j=[`street`,`humanitarian`,`satellite`,`topo`];function M(e){if(!e._map||!e._layers)return;let t=j[(j.indexOf(e._currentLayer)+1)%j.length],n=e._layers[e._currentLayer];n&&e._map.removeLayer(n);let r=e._layers[t];r&&!r._map&&r.addTo(e._map),e._currentLayer=t,E(e,[0,120,300])}function me(t){return e`<button class="ctrl-btn" type="button"
        @click=${()=>M(t)}
        aria-label="${t.labels?.switch_layer||`Cambia Layer`}"
        title="${t.labels?.switch_layer||`Cambia Layer`}">
        ${h(`squares-2x2`)}
    </button>`}var he=Object.freeze({enableHighAccuracy:!1,timeout:8e3,maximumAge:6e5}),N=Object.freeze({enableHighAccuracy:!0,timeout:15e3,maximumAge:0});async function P(e=globalThis.navigator){try{if(!e?.permissions?.query)return`unknown`;let t=await e.permissions.query({name:`geolocation`});return typeof t?.state==`string`?t.state:`unknown`}catch{return`unknown`}}function F(e=globalThis.navigator){let t=e?.geolocation;return t?t.isNativeBridge===!0||globalThis.isSecureContext!==!1:!1}async function I({whenPrompt:e=!1,nav:t=globalThis.navigator}={}){if(!F(t))return!1;if(t.geolocation.isNativeBridge===!0)return e;let n=await P(t);return n===`granted`||e&&n!==`denied`}function L(e=globalThis.navigator?.userAgent??``){return/FBAN|FBAV|FB_IAB|Instagram|BytedanceWebview|musical_ly|TikTok|Snapchat|LinkedInApp|MicroMessenger|\bLine\//i.test(e)}function ge(e,t,n,r=globalThis.navigator){return L(n)&&t.location_in_app?t.location_in_app:e===1&&r?.geolocation?.isNativeBridge===!0&&t.location_blocked_app?t.location_blocked_app:e===1?t.geo_blocked||t.location_unavailable||``:e===2&&t.location_off?t.location_off:e===3&&t.location_timeout?t.location_timeout:t.location_unavailable||``}function R(e){let t=Number(e?.coords?.accuracy);return Number.isFinite(t)&&t>=0?t:1/0}function z(e={}){let t=e.geolocation??globalThis.navigator?.geolocation,n=e.refineMs??15e3,r=e.setTimer??globalThis.setTimeout.bind(globalThis),i=e.clearTimer??globalThis.clearTimeout.bind(globalThis),a=e.onUpdate??(()=>{}),o=e.deadlineMs??45e3,s=e.now??(()=>Date.now()),c=e=>Number.isFinite(e?.timestamp)&&s()-e.timestamp>6e4,l=e=>R(e)<=50&&!c(e),u=null,d=null,f=null,p=null,m=!1,h,g=new Promise(e=>{h=e}),_=(e=null)=>{m||(m=!0,d!==null&&(t.clearWatch(d),d=null),f!==null&&(i(f),f=null),p!==null&&(i(p),p=null),h({position:u,accuracy:R(u),errorCode:u?null:e}))},v=(e,t)=>{if(m)return!1;let n=u!==null&&c(u)&&!c(e);return u!==null&&R(e)>=R(u)&&!n?!1:(u=e,a(e,{accuracy:R(e),stage:t}),!0)},ee=()=>{n<=0||l(u)||typeof t.watchPosition!=`function`?_():(f=r(()=>_(),n),d=t.watchPosition(e=>{v(e,`refine`),l(u)&&_()},()=>_(),N))},y=e=>{t.getCurrentPosition(e=>{v(e,`precise`),_()},t=>_(t?.code??e),N)};return t?.getCurrentPosition?(o>0&&(p=r(()=>_(3),o)),t.getCurrentPosition(e=>{v(e,`fast`),ee()},e=>{let t=e?.code??2;t===1?_(t):y(t)},he),{promise:g,cancel:()=>_()}):(_(2),{promise:g,cancel:()=>_()})}var _e=`/api/geo/location-reports`;function ve(e,t,{nav:n=globalThis.navigator,fetchImpl:r=globalThis.fetch}={}){let i=Number.isFinite(e.accuracy)?Math.round(e.accuracy):null,a={outcome:e.position?i!==null&&i<=500?`precise`:`approximate`:`error`,error_code:e.position?null:e.errorCode,accuracy:i,stage:t.stage??null,permission:t.permission??`unknown`,duration_ms:Number.isFinite(t.durationMs)?Math.round(t.durationMs):null,in_app:L(n?.userAgent??``),native:n?.geolocation?.isNativeBridge===!0,explicit:t.explicit===!0};try{r?.(_e,{method:`POST`,keepalive:!0,headers:{"Content-Type":`application/json`,Accept:`application/json`},body:JSON.stringify(a)})?.catch?.(()=>{})}catch{}return a}typeof window<`u`&&(window.fixcityGeolocation=Object.freeze({locateUser:z,mayLocateAutomatically:I,isInAppBrowser:L}));function B(e,t){let n={...T(),...e.labels||{}};if(e._locationError=t?n.location_unavailable||``:e._lat==null&&n.no_position||``,t&&e._map&&!e._isUserCentered){let t=e._initialView;e._lat!=null&&e._lng!=null?e._map.setView([e._lat,e._lng],Math.max(e._map.getZoom(),e.zoom),{animate:!1}):t&&e._map.setView([t.lat,t.lng],t.zoom,{animate:!1})}e.requestUpdate?.()}function ye(e,t){let n=Number.isFinite(t)?t:14;return e<=50?Math.max(n,18):e<=500?Math.max(n,16):Math.max(n,14)}async function V(e,t={}){let{showLoading:n=!0,auto:r=!1}=t;if(!F()){B(e,!r);return}if(e.isLocating||e._geolocRequested&&!n&&e._geoTask)return;if(r&&!await I({whenPrompt:!0})){B(e,!1);return}e._geolocRequested=!0,e._geoPin=null,n&&(e.isLocating=!0,e.requestUpdate?.());let i={...T(),...e.labels||{}};e._geoTask?.cancel();let a=Date.now(),o=P(),s=null,c=z({onUpdate:(t,{accuracy:r,stage:a})=>{if(s=a,typeof e._handleMapInteraction==`function`&&e._geoPin!==null&&(e._lat!==e._geoPin.lat||e._lng!==e._geoPin.lng))return;let o=t.coords.latitude,c=t.coords.longitude;typeof e._handleMapInteraction==`function`&&e._handleMapInteraction(o,c,`geolocation`),e._geoPin={lat:e._lat??o,lng:e._lng??c},e._locationAccuracy=r,e.geolocated=!0,e._locationError=r>500?(i.location_approximate||``).replace(`:meters`,String(Math.round(r))):``,e._map&&(e._map.setView([o,c],ye(r,e.zoom),{animate:!1}),e._isUserCentered=!0,E(e,[150])),n&&(e.isLocating=!1),e.requestUpdate?.()}});e._geoTask=c;let l=await c.promise;e._geoTask===c&&(e._geoTask=null,o.then(e=>ve(l,{stage:s,permission:e,durationMs:Date.now()-a,explicit:!r})),e._geolocRequested=!1,n&&(e.isLocating=!1),l.position===null?(e.geolocated=!1,B(e,!r),r||(e._locationError=ge(l.errorCode,i),e.requestUpdate?.())):e.requestUpdate?.())}function be(t){return e`<button class="ctrl-btn" type="button"
        @click=${()=>V(t)}
        ?disabled=${t.isLocating}
        aria-label="${t.labels?.use_location||`Mia posizione`}"
        title="${t.labels?.use_location||`Mia posizione`}">
        ${t.isLocating?e`<svg class="animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" opacity=".25"/><path d="M4 12a8 8 0 018-8" opacity=".75"/></svg>`:h(`map-pin`)}
    </button>`}var xe=`https://tile.openstreetmap.org/{z}/{x}/{y}.png`,Se=`https://nominatim.openstreetmap.org`;function H(e){let t=typeof document<`u`?document.documentElement?.dataset?.[e]:void 0;return typeof t==`string`&&t.trim()!==``?t.trim():null}function Ce(){return H(`geoTileUrl`)??xe}function U(e){let t=(H(`geoNominatimUrl`)??Se).replace(/\/+$/,``);return new URL(`${t}/${e}`,window.location.origin)}var W=3;function we(e){let t=e.renderRoot??e,n=typeof t.querySelector==`function`?t.querySelector.bind(t):null;if(!n)return;let r=n(`.map-picker-search-input`);r||=n(`.search-box`)?.querySelector(`input`)??null,r&&typeof r.focus==`function`&&(r.focus(),document.activeElement!==r&&setTimeout(()=>r.focus(),50))}function G(e){if(e.showSearch===!1)return;let t=e._searchOpen;e._searchOpen=!e._searchOpen,e._searchOpen||(e.searchQuery=``,e.searchResults=[],e.showSearchResults=!1),e.requestUpdate?.(),e._searchOpen&&!t&&e.updateComplete?.then(()=>we(e))}function K(e){e._searchOpen=!1,e.searchQuery=``,e.searchResults=[],e.showSearchResults=!1,e.requestUpdate?.()}function Te(e,t){t.key===`Escape`?K(e):t.key===`Enter`&&(t.preventDefault(),q(e,{selectFirst:!0}))}function Ee(e,t){e.searchQuery=t||``,e.showSearchResults=!1,e._searchDebounce&&clearTimeout(e._searchDebounce),e.searchQuery.trim().length<W&&(e.searchResults=[]),e.requestUpdate?.()}async function q(e,t={}){let n=String(e.searchQuery||``).trim();if(n.length<W)e.searchResults=[],e.showSearchResults=!1,e.requestUpdate?.();else{e.isSearching=!0,e.requestUpdate?.();try{let r=await ke(e,n);e.searchResults=Array.isArray(r)?r:[],e.showSearchResults=e.searchResults.length>0,t.selectFirst&&e.searchResults[0]&&De(e,e.searchResults[0])}catch(t){console.warn(`[map-search] Address search failed`,t),e.searchResults=[],e.showSearchResults=!1}finally{e.isSearching=!1,e.requestUpdate?.()}}}function De(e,t){let n=Number.parseFloat(t.lat),r=Number.parseFloat(t.lon??t.lng);if(!Number.isFinite(n)||!Number.isFinite(r))return;let i=t.display_name||`${n}, ${r}`,a=Oe(t,n,r,i);e.searchQuery=i,e.searchResults=[],e.showSearchResults=!1,typeof e._handleSearchSelection==`function`?e._handleSearchSelection(t,n,r,a):typeof e._handleMapInteraction==`function`?e._handleMapInteraction(n,r,`search`):e._map&&e._map.setView([n,r],Math.max(e._map.getZoom(),16)),e.dispatchEvent(new CustomEvent(`address-selected`,{detail:{result:t,address:i,lat:n,lng:r,latitude:n,longitude:r,payload:a},bubbles:!0,composed:!0})),e.requestUpdate?.()}function Oe(e,t,n,r){let i=e&&typeof e.address==`object`&&e.address!==null?e.address:{},a=(...e)=>{for(let t of e)if(typeof t==`string`&&t.trim()!==``)return t;return null};return{lat:t,lng:n,latitude:t,longitude:n,address:r,display_name:e?.display_name??r,provider:`nominatim`,place_id:e?.place_id??null,osm_type:e?.osm_type??null,osm_id:e?.osm_id??null,licence:e?.licence??null,importance:typeof e?.importance==`number`?e.importance:null,type:e?.type??null,class:e?.class??null,boundingbox:Array.isArray(e?.boundingbox)?e.boundingbox:null,street:a(i.road,i.pedestrian,i.footway,i.path,i.residential,i.highway),street_number:a(i.house_number),zip:a(i.postcode),postcode:a(i.postcode),city:a(i.city,i.town,i.village,i.municipality,i.hamlet,i.county),suburb:a(i.suburb,i.neighbourhood,i.quarter,i.city_district),province:a(i.province,i.county,i.state_district),state:a(i.state,i.region),country:a(i.country),country_code:a(i.country_code),address_details:i,raw:e}}async function ke(e,t){if(typeof e.searchAddress==`function`)return e.searchAddress(t);let n=U(`search`);n.searchParams.set(`format`,`json`),n.searchParams.set(`addressdetails`,`1`),n.searchParams.set(`limit`,`5`),n.searchParams.set(`q`,t);let r=await fetch(n.toString(),{headers:{"Accept-Language":document.documentElement.lang||`it`}});if(!r.ok)throw Error(`HTTP ${r.status}`);return r.json()}var Ae=Object.freeze({updateSearchQuery:Ee,handleSearchKeydown:Te,executeAddressSearch:q,selectSearchResult:De,closeSearch:K,toggleSearch:G});function je(t,n=Ae){let r=t.labels||{},i=r.search_placeholder||`Cerca indirizzo...`,a=Array.isArray(t.searchResults)?t.searchResults:[],o=!!(t.showSearchResults&&a.length>0);return e`
        <div class="search-box geo-address-search geo-search-expanded"
             @click="${e=>e.stopPropagation()}">
            <input
                type="text"
                class="map-picker-search-input"
                placeholder="${i}"
                aria-label="${i}"
                autocomplete="off"
                .value="${t.searchQuery||``}"
                @input="${e=>n.updateSearchQuery(t,e.target.value)}"
                @keydown="${e=>n.handleSearchKeydown(t,e)}"
            />
            <button
                class="ctrl-btn"
                type="button"
                aria-label="${r.search||`Cerca`}"
                title="${r.search||`Cerca`}"
                @click="${()=>n.executeAddressSearch(t,{selectFirst:!0})}"
            >
                ${t.isSearching?e`<svg class="animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" opacity=".25"/><path d="M4 12a8 8 0 018-8" opacity=".75"/></svg>`:h(`magnifying-glass`)}
            </button>
            <button
                class="ctrl-btn geo-search-close"
                type="button"
                aria-label="${r.close_search||`Chiudi ricerca`}"
                title="${r.close_search||`Chiudi ricerca`}"
                @click="${()=>n.closeSearch(t)}"
            >
                ${h(`x-mark`)}
            </button>

            ${o?e`
                <ul class="geo-address-search-results" role="listbox">
                    ${a.map(r=>e`
                        <li
                            role="option"
                            @click="${()=>n.selectSearchResult(t,r)}"
                            title="${r.display_name||``}"
                        >
                            ${r.display_name||`${r.lat}, ${r.lon}`}
                        </li>
                    `)}
                </ul>
            `:``}
        </div>
    `}function Me(t){return t.showSearch===!1?e``:e`
        <button class="ctrl-btn" type="button"
            @click=${e=>{e.stopPropagation(),G(t)}}
            aria-label="${t.labels?.search||`Cerca indirizzo`}"
            title="${t.labels?.search||`Cerca indirizzo`}">
            ${h(`magnifying-glass`)}
        </button>
    `}var Ne=[Me,ce,be,me,A],Pe=[A];function Fe(t){return e`
        <div class="layer-controls-overlay">
            ${(t.readonly?Pe:Ne).map(e=>e(t))}
        </div>
        <div class="map-control-status" role="status" aria-live="polite">${t._locationError?e`<span>${t._locationError}</span><button type="button" class="map-control-status__close"
                aria-label=${{...T(),...t.labels||{}}.close_status}
                @click=${()=>{t._locationError=``,t.requestUpdate?.()}}>×</button>`:a}</div>
    `}var J=n(o(),1),Ie=`&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors`,Le=`Tiles &copy; Esri`;function Re(e){return{street:e.tileLayer(Ce(),{maxZoom:19,attribution:Ie}),humanitarian:e.tileLayer(`https://{s}.tile.openstreetmap.fr/hot/{z}/{x}/{y}.png`,{maxZoom:19,attribution:`${Ie}, stile <a href="https://www.hotosm.org/">HOT</a>`}),satellite:e.tileLayer(`https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}`,{maxZoom:19,attribution:Le}),topo:e.tileLayer(`https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}`,{maxZoom:19,attribution:Le})}}function ze(e,t,n){[0,50,150,300,500,800,1200].forEach(r=>{setTimeout(()=>{e.offsetParent!==null&&t&&(t.invalidateSize({animate:!1}),Be(e,t,r),n())},r)})}function Be(e,t,n){if(!e._shouldRecenterAfterResize||!e._marker)return;let r=e._marker.getLatLng?.();r&&(t.setView(r,t.getZoom(),{animate:!1}),n>=800&&(e._shouldRecenterAfterResize=!1))}function Y(e){e._map&&ze(e,e._map,()=>{})}function Ve(e){let{resizeObserver:t,mutationObserver:n}=Ue(e,()=>Y(e));e._resizeObserver=t,e._mutationObserver=n}function He(e){e._resizeObserver&&=(e._resizeObserver.disconnect(),null),e._mutationObserver&&=(e._mutationObserver.disconnect(),null)}function Ue(e,t){let n=new ResizeObserver(t);n.observe(e);let r=new MutationObserver(()=>{e.offsetParent!==null&&t()}),i=e.parentElement;for(let e=0;e<20&&i;e++)r.observe(i,{attributes:!0,attributeFilter:[`class`,`style`,`hidden`]}),i=i.parentElement;return{resizeObserver:n,mutationObserver:r}}function We(e){return!e||typeof e!=`object`?{lat:null,lng:null}:{lat:e.lat??e.latitude??null,lng:e.lng??e.longitude??null}}function Ge(e,t){let n=Number.parseFloat(Number.parseFloat(e).toFixed(6)),r=Number.parseFloat(Number.parseFloat(t).toFixed(6));return!Number.isFinite(n)||!Number.isFinite(r)?null:{lat:n,lng:r}}var Ke={"Africa/Abidjan":[5.32,-4.03],"Africa/Accra":[5.55,-.22],"Africa/Addis_Ababa":[9.03,38.7],"Africa/Algiers":[36.78,3.05],"Africa/Asmara":[15.33,38.88],"Africa/Asmera":[15.33,38.88],"Africa/Bamako":[12.65,-8],"Africa/Bangui":[4.37,18.58],"Africa/Banjul":[13.47,-16.65],"Africa/Bissau":[11.85,-15.58],"Africa/Blantyre":[-15.78,35],"Africa/Brazzaville":[-4.27,15.28],"Africa/Bujumbura":[-3.38,29.37],"Africa/Cairo":[30.05,31.25],"Africa/Casablanca":[33.65,-7.58],"Africa/Ceuta":[35.88,-5.32],"Africa/Conakry":[9.52,-13.72],"Africa/Dakar":[14.67,-17.43],"Africa/Dar_es_Salaam":[-6.8,39.28],"Africa/Djibouti":[11.6,43.15],"Africa/Douala":[4.05,9.7],"Africa/El_Aaiun":[27.15,-13.2],"Africa/Freetown":[8.5,-13.25],"Africa/Gaborone":[-24.65,25.92],"Africa/Harare":[-17.83,31.05],"Africa/Johannesburg":[-26.25,28],"Africa/Juba":[4.85,31.62],"Africa/Kampala":[.32,32.42],"Africa/Khartoum":[15.6,32.53],"Africa/Kigali":[-1.95,30.07],"Africa/Kinshasa":[-4.3,15.3],"Africa/Lagos":[6.45,3.4],"Africa/Libreville":[.38,9.45],"Africa/Lome":[6.13,1.22],"Africa/Luanda":[-8.8,13.23],"Africa/Lubumbashi":[-11.67,27.47],"Africa/Lusaka":[-15.42,28.28],"Africa/Malabo":[3.75,8.78],"Africa/Maputo":[-25.97,32.58],"Africa/Maseru":[-29.47,27.5],"Africa/Mbabane":[-26.3,31.1],"Africa/Mogadishu":[2.07,45.37],"Africa/Monrovia":[6.3,-10.78],"Africa/Nairobi":[-1.28,36.82],"Africa/Ndjamena":[12.12,15.05],"Africa/Niamey":[13.52,2.12],"Africa/Nouakchott":[18.1,-15.95],"Africa/Ouagadougou":[12.37,-1.52],"Africa/Porto-Novo":[6.48,2.62],"Africa/Sao_Tome":[.33,6.73],"Africa/Timbuktu":[12.65,-8],"Africa/Tripoli":[32.9,13.18],"Africa/Tunis":[36.8,10.18],"Africa/Windhoek":[-22.57,17.1],"America/Adak":[51.88,-176.66],"America/Anchorage":[61.22,-149.9],"America/Anguilla":[18.2,-63.07],"America/Antigua":[17.05,-61.8],"America/Araguaina":[-7.2,-48.2],"America/Argentina/Buenos_Aires":[-34.6,-58.45],"America/Argentina/Catamarca":[-28.47,-65.78],"America/Argentina/ComodRivadavia":[-28.47,-65.78],"America/Argentina/Cordoba":[-31.4,-64.18],"America/Argentina/Jujuy":[-24.18,-65.3],"America/Argentina/La_Rioja":[-29.43,-66.85],"America/Argentina/Mendoza":[-32.88,-68.82],"America/Argentina/Rio_Gallegos":[-51.63,-69.22],"America/Argentina/Salta":[-24.78,-65.42],"America/Argentina/San_Juan":[-31.53,-68.52],"America/Argentina/San_Luis":[-33.32,-66.35],"America/Argentina/Tucuman":[-26.82,-65.22],"America/Argentina/Ushuaia":[-54.8,-68.3],"America/Aruba":[12.5,-69.97],"America/Asuncion":[-25.27,-57.67],"America/Atikokan":[48.76,-91.62],"America/Atka":[51.88,-176.66],"America/Bahia":[-12.98,-38.52],"America/Bahia_Banderas":[20.8,-105.25],"America/Barbados":[13.1,-59.62],"America/Belem":[-1.45,-48.48],"America/Belize":[17.5,-88.2],"America/Blanc-Sablon":[51.42,-57.12],"America/Boa_Vista":[2.82,-60.67],"America/Bogota":[4.6,-74.08],"America/Boise":[43.61,-116.2],"America/Buenos_Aires":[-34.6,-58.45],"America/Cambridge_Bay":[69.11,-105.05],"America/Campo_Grande":[-20.45,-54.62],"America/Cancun":[21.08,-86.77],"America/Caracas":[10.5,-66.93],"America/Catamarca":[-28.47,-65.78],"America/Cayenne":[4.93,-52.33],"America/Cayman":[19.3,-81.38],"America/Chicago":[41.85,-87.65],"America/Chihuahua":[28.63,-106.08],"America/Ciudad_Juarez":[31.73,-106.48],"America/Coral_Harbour":[48.76,-91.62],"America/Cordoba":[-31.4,-64.18],"America/Costa_Rica":[9.93,-84.08],"America/Coyhaique":[-45.57,-72.07],"America/Creston":[49.1,-116.52],"America/Cuiaba":[-15.58,-56.08],"America/Curacao":[12.18,-69],"America/Danmarkshavn":[76.77,-18.67],"America/Dawson":[64.07,-139.42],"America/Dawson_Creek":[55.77,-120.23],"America/Denver":[39.74,-104.98],"America/Detroit":[42.33,-83.05],"America/Dominica":[15.3,-61.4],"America/Edmonton":[53.55,-113.47],"America/Eirunepe":[-6.67,-69.87],"America/El_Salvador":[13.7,-89.2],"America/Ensenada":[32.53,-117.02],"America/Fort_Nelson":[58.8,-122.7],"America/Fort_Wayne":[39.77,-86.16],"America/Fortaleza":[-3.72,-38.5],"America/Glace_Bay":[46.2,-59.95],"America/Godthab":[64.18,-51.73],"America/Goose_Bay":[53.33,-60.42],"America/Grand_Turk":[21.47,-71.13],"America/Grenada":[12.05,-61.75],"America/Guadeloupe":[16.23,-61.53],"America/Guatemala":[14.63,-90.52],"America/Guayaquil":[-2.17,-79.83],"America/Guyana":[6.8,-58.17],"America/Halifax":[44.65,-63.6],"America/Havana":[23.13,-82.37],"America/Hermosillo":[29.07,-110.97],"America/Indiana/Indianapolis":[39.77,-86.16],"America/Indiana/Knox":[41.3,-86.63],"America/Indiana/Marengo":[38.38,-86.34],"America/Indiana/Petersburg":[38.49,-87.28],"America/Indiana/Tell_City":[37.95,-86.76],"America/Indiana/Vevay":[38.75,-85.07],"America/Indiana/Vincennes":[38.68,-87.53],"America/Indiana/Winamac":[41.05,-86.6],"America/Indianapolis":[39.77,-86.16],"America/Inuvik":[68.35,-133.72],"America/Iqaluit":[63.73,-68.47],"America/Jamaica":[17.97,-76.79],"America/Jujuy":[-24.18,-65.3],"America/Juneau":[58.3,-134.42],"America/Kentucky/Louisville":[38.25,-85.76],"America/Kentucky/Monticello":[36.83,-84.85],"America/Knox_IN":[41.3,-86.63],"America/Kralendijk":[12.15,-68.28],"America/La_Paz":[-16.5,-68.15],"America/Lima":[-12.05,-77.05],"America/Los_Angeles":[34.05,-118.24],"America/Louisville":[38.25,-85.76],"America/Lower_Princes":[18.05,-63.05],"America/Maceio":[-9.67,-35.72],"America/Managua":[12.15,-86.28],"America/Manaus":[-3.13,-60.02],"America/Marigot":[18.07,-63.08],"America/Martinique":[14.6,-61.08],"America/Matamoros":[25.83,-97.5],"America/Mazatlan":[23.22,-106.42],"America/Mendoza":[-32.88,-68.82],"America/Menominee":[45.11,-87.61],"America/Merida":[20.97,-89.62],"America/Metlakatla":[55.13,-131.58],"America/Mexico_City":[19.4,-99.15],"America/Miquelon":[47.05,-56.33],"America/Moncton":[46.1,-64.78],"America/Monterrey":[25.67,-100.32],"America/Montevideo":[-34.91,-56.21],"America/Montreal":[43.65,-79.38],"America/Montserrat":[16.72,-62.22],"America/Nassau":[25.08,-77.35],"America/New_York":[40.71,-74.01],"America/Nipigon":[43.65,-79.38],"America/Nome":[64.5,-165.41],"America/Noronha":[-3.85,-32.42],"America/North_Dakota/Beulah":[47.26,-101.78],"America/North_Dakota/Center":[47.12,-101.3],"America/North_Dakota/New_Salem":[46.85,-101.41],"America/Nuuk":[64.18,-51.73],"America/Ojinaga":[29.57,-104.42],"America/Panama":[8.97,-79.53],"America/Pangnirtung":[63.73,-68.47],"America/Paramaribo":[5.83,-55.17],"America/Phoenix":[33.45,-112.07],"America/Port-au-Prince":[18.53,-72.33],"America/Port_of_Spain":[10.65,-61.52],"America/Porto_Acre":[-9.97,-67.8],"America/Porto_Velho":[-8.77,-63.9],"America/Puerto_Rico":[18.47,-66.11],"America/Punta_Arenas":[-53.15,-70.92],"America/Rainy_River":[49.88,-97.15],"America/Rankin_Inlet":[62.82,-92.08],"America/Recife":[-8.05,-34.9],"America/Regina":[50.4,-104.65],"America/Resolute":[74.7,-94.83],"America/Rio_Branco":[-9.97,-67.8],"America/Rosario":[-31.4,-64.18],"America/Santa_Isabel":[32.53,-117.02],"America/Santarem":[-2.43,-54.87],"America/Santiago":[-33.45,-70.67],"America/Santo_Domingo":[18.47,-69.9],"America/Sao_Paulo":[-23.53,-46.62],"America/Scoresbysund":[70.48,-21.97],"America/Shiprock":[39.74,-104.98],"America/Sitka":[57.18,-135.3],"America/St_Barthelemy":[17.88,-62.85],"America/St_Johns":[47.57,-52.72],"America/St_Kitts":[17.3,-62.72],"America/St_Lucia":[14.02,-61],"America/St_Thomas":[18.35,-64.93],"America/St_Vincent":[13.15,-61.23],"America/Swift_Current":[50.28,-107.83],"America/Tegucigalpa":[14.1,-87.22],"America/Thule":[76.57,-68.78],"America/Thunder_Bay":[43.65,-79.38],"America/Tijuana":[32.53,-117.02],"America/Toronto":[43.65,-79.38],"America/Tortola":[18.45,-64.62],"America/Vancouver":[49.27,-123.12],"America/Virgin":[18.35,-64.93],"America/Whitehorse":[60.72,-135.05],"America/Winnipeg":[49.88,-97.15],"America/Yakutat":[59.55,-139.73],"America/Yellowknife":[53.55,-113.47],"Antarctica/Casey":[-66.28,110.52],"Antarctica/Davis":[-68.58,77.97],"Antarctica/DumontDUrville":[-66.67,140.02],"Antarctica/Macquarie":[-54.5,158.95],"Antarctica/Mawson":[-67.6,62.88],"Antarctica/McMurdo":[-77.83,166.6],"Antarctica/Palmer":[-64.8,-64.1],"Antarctica/Rothera":[-67.57,-68.13],"Antarctica/South_Pole":[-77.83,166.6],"Antarctica/Syowa":[-69.01,39.59],"Antarctica/Troll":[-72.01,2.53],"Antarctica/Vostok":[-78.4,106.9],"Arctic/Longyearbyen":[78,16],"Asia/Aden":[12.75,45.2],"Asia/Almaty":[43.25,76.95],"Asia/Amman":[31.95,35.93],"Asia/Anadyr":[64.75,177.48],"Asia/Aqtau":[44.52,50.27],"Asia/Aqtobe":[50.28,57.17],"Asia/Ashgabat":[37.95,58.38],"Asia/Ashkhabad":[37.95,58.38],"Asia/Atyrau":[47.12,51.93],"Asia/Baghdad":[33.35,44.42],"Asia/Bahrain":[26.38,50.58],"Asia/Baku":[40.38,49.85],"Asia/Bangkok":[13.75,100.52],"Asia/Barnaul":[53.37,83.75],"Asia/Beirut":[33.88,35.5],"Asia/Bishkek":[42.9,74.6],"Asia/Brunei":[4.93,114.92],"Asia/Calcutta":[22.53,88.37],"Asia/Chita":[52.05,113.47],"Asia/Choibalsan":[47.92,106.88],"Asia/Chongqing":[31.23,121.47],"Asia/Chungking":[31.23,121.47],"Asia/Colombo":[6.93,79.85],"Asia/Dacca":[23.72,90.42],"Asia/Damascus":[33.5,36.3],"Asia/Dhaka":[23.72,90.42],"Asia/Dili":[-8.55,125.58],"Asia/Dubai":[25.3,55.3],"Asia/Dushanbe":[38.58,68.8],"Asia/Famagusta":[35.12,33.95],"Asia/Gaza":[31.5,34.47],"Asia/Harbin":[31.23,121.47],"Asia/Hebron":[31.53,35.1],"Asia/Ho_Chi_Minh":[10.75,106.67],"Asia/Hong_Kong":[22.28,114.15],"Asia/Hovd":[48.02,91.65],"Asia/Irkutsk":[52.27,104.33],"Asia/Istanbul":[41.02,28.97],"Asia/Jakarta":[-6.17,106.8],"Asia/Jayapura":[-2.53,140.7],"Asia/Jerusalem":[31.78,35.22],"Asia/Kabul":[34.52,69.2],"Asia/Kamchatka":[53.02,158.65],"Asia/Karachi":[24.87,67.05],"Asia/Kashgar":[43.8,87.58],"Asia/Kathmandu":[27.72,85.32],"Asia/Katmandu":[27.72,85.32],"Asia/Khandyga":[62.66,135.55],"Asia/Kolkata":[22.53,88.37],"Asia/Krasnoyarsk":[56.02,92.83],"Asia/Kuala_Lumpur":[3.17,101.7],"Asia/Kuching":[1.55,110.33],"Asia/Kuwait":[29.33,47.98],"Asia/Macao":[22.2,113.54],"Asia/Macau":[22.2,113.54],"Asia/Magadan":[59.57,150.8],"Asia/Makassar":[-5.12,119.4],"Asia/Manila":[14.59,120.97],"Asia/Muscat":[23.6,58.58],"Asia/Nicosia":[35.17,33.37],"Asia/Novokuznetsk":[53.75,87.12],"Asia/Novosibirsk":[55.03,82.92],"Asia/Omsk":[55,73.4],"Asia/Oral":[51.22,51.35],"Asia/Phnom_Penh":[11.55,104.92],"Asia/Pontianak":[-.03,109.33],"Asia/Pyongyang":[39.02,125.75],"Asia/Qatar":[25.28,51.53],"Asia/Qostanay":[53.2,63.62],"Asia/Qyzylorda":[44.8,65.47],"Asia/Rangoon":[16.78,96.17],"Asia/Riyadh":[24.63,46.72],"Asia/Saigon":[10.75,106.67],"Asia/Sakhalin":[46.97,142.7],"Asia/Samarkand":[39.67,66.8],"Asia/Seoul":[37.55,126.97],"Asia/Shanghai":[31.23,121.47],"Asia/Singapore":[1.28,103.85],"Asia/Srednekolymsk":[67.47,153.72],"Asia/Taipei":[25.05,121.5],"Asia/Tashkent":[41.33,69.3],"Asia/Tbilisi":[41.72,44.82],"Asia/Tehran":[35.67,51.43],"Asia/Tel_Aviv":[31.78,35.22],"Asia/Thimbu":[27.47,89.65],"Asia/Thimphu":[27.47,89.65],"Asia/Tokyo":[35.65,139.74],"Asia/Tomsk":[56.5,84.97],"Asia/Ujung_Pandang":[-5.12,119.4],"Asia/Ulaanbaatar":[47.92,106.88],"Asia/Ulan_Bator":[47.92,106.88],"Asia/Urumqi":[43.8,87.58],"Asia/Ust-Nera":[64.56,143.23],"Asia/Vientiane":[17.97,102.6],"Asia/Vladivostok":[43.17,131.93],"Asia/Yakutsk":[62,129.67],"Asia/Yangon":[16.78,96.17],"Asia/Yekaterinburg":[56.85,60.6],"Asia/Yerevan":[40.18,44.5],"Atlantic/Azores":[37.73,-25.67],"Atlantic/Bermuda":[32.28,-64.77],"Atlantic/Canary":[28.1,-15.4],"Atlantic/Cape_Verde":[14.92,-23.52],"Atlantic/Faeroe":[62.02,-6.77],"Atlantic/Faroe":[62.02,-6.77],"Atlantic/Jan_Mayen":[59.92,10.75],"Atlantic/Madeira":[32.63,-16.9],"Atlantic/Reykjavik":[64.15,-21.85],"Atlantic/South_Georgia":[-54.27,-36.53],"Atlantic/St_Helena":[-15.92,-5.7],"Atlantic/Stanley":[-51.7,-57.85],"Australia/ACT":[-33.87,151.22],"Australia/Adelaide":[-34.92,138.58],"Australia/Brisbane":[-27.47,153.03],"Australia/Broken_Hill":[-31.95,141.45],"Australia/Canberra":[-33.87,151.22],"Australia/Currie":[-42.88,147.32],"Australia/Darwin":[-12.47,130.83],"Australia/Eucla":[-31.72,128.87],"Australia/Hobart":[-42.88,147.32],"Australia/LHI":[-31.55,159.08],"Australia/Lindeman":[-20.27,149],"Australia/Lord_Howe":[-31.55,159.08],"Australia/Melbourne":[-37.82,144.97],"Australia/NSW":[-33.87,151.22],"Australia/North":[-12.47,130.83],"Australia/Perth":[-31.95,115.85],"Australia/Queensland":[-27.47,153.03],"Australia/South":[-34.92,138.58],"Australia/Sydney":[-33.87,151.22],"Australia/Tasmania":[-42.88,147.32],"Australia/Victoria":[-37.82,144.97],"Australia/West":[-31.95,115.85],"Australia/Yancowinna":[-31.95,141.45],"Brazil/Acre":[-9.97,-67.8],"Brazil/DeNoronha":[-3.85,-32.42],"Brazil/East":[-23.53,-46.62],"Brazil/West":[-3.13,-60.02],CET:[50.83,4.33],CST6CDT:[41.85,-87.65],"Canada/Atlantic":[44.65,-63.6],"Canada/Central":[49.88,-97.15],"Canada/Eastern":[43.65,-79.38],"Canada/Mountain":[53.55,-113.47],"Canada/Newfoundland":[47.57,-52.72],"Canada/Pacific":[49.27,-123.12],"Canada/Saskatchewan":[50.4,-104.65],"Canada/Yukon":[60.72,-135.05],"Chile/Continental":[-33.45,-70.67],"Chile/EasterIsland":[-27.15,-109.43],Cuba:[23.13,-82.37],EET:[37.97,23.72],EST:[8.97,-79.53],EST5EDT:[40.71,-74.01],Egypt:[30.05,31.25],Eire:[53.33,-6.25],"Europe/Amsterdam":[52.37,4.9],"Europe/Andorra":[42.5,1.52],"Europe/Astrakhan":[46.35,48.05],"Europe/Athens":[37.97,23.72],"Europe/Belfast":[51.51,-.13],"Europe/Belgrade":[44.83,20.5],"Europe/Berlin":[52.5,13.37],"Europe/Bratislava":[48.15,17.12],"Europe/Brussels":[50.83,4.33],"Europe/Bucharest":[44.43,26.1],"Europe/Budapest":[47.5,19.08],"Europe/Busingen":[47.7,8.68],"Europe/Chisinau":[47,28.83],"Europe/Copenhagen":[55.67,12.58],"Europe/Dublin":[53.33,-6.25],"Europe/Gibraltar":[36.13,-5.35],"Europe/Guernsey":[49.45,-2.54],"Europe/Helsinki":[60.17,24.97],"Europe/Isle_of_Man":[54.15,-4.47],"Europe/Istanbul":[41.02,28.97],"Europe/Jersey":[49.18,-2.11],"Europe/Kaliningrad":[54.72,20.5],"Europe/Kiev":[50.43,30.52],"Europe/Kirov":[58.6,49.65],"Europe/Kyiv":[50.43,30.52],"Europe/Lisbon":[38.72,-9.13],"Europe/Ljubljana":[46.05,14.52],"Europe/London":[51.51,-.13],"Europe/Luxembourg":[49.6,6.15],"Europe/Madrid":[40.4,-3.68],"Europe/Malta":[35.9,14.52],"Europe/Mariehamn":[60.1,19.95],"Europe/Minsk":[53.9,27.57],"Europe/Monaco":[43.7,7.38],"Europe/Moscow":[55.76,37.62],"Europe/Nicosia":[35.17,33.37],"Europe/Oslo":[59.92,10.75],"Europe/Paris":[48.87,2.33],"Europe/Podgorica":[42.43,19.27],"Europe/Prague":[50.08,14.43],"Europe/Riga":[56.95,24.1],"Europe/Rome":[41.9,12.48],"Europe/Samara":[53.2,50.15],"Europe/San_Marino":[43.92,12.47],"Europe/Sarajevo":[43.87,18.42],"Europe/Saratov":[51.57,46.03],"Europe/Simferopol":[44.95,34.1],"Europe/Skopje":[41.98,21.43],"Europe/Sofia":[42.68,23.32],"Europe/Stockholm":[59.33,18.05],"Europe/Tallinn":[59.42,24.75],"Europe/Tirane":[41.33,19.83],"Europe/Tiraspol":[47,28.83],"Europe/Ulyanovsk":[54.33,48.4],"Europe/Uzhgorod":[50.43,30.52],"Europe/Vaduz":[47.15,9.52],"Europe/Vatican":[41.9,12.45],"Europe/Vienna":[48.22,16.33],"Europe/Vilnius":[54.68,25.32],"Europe/Volgograd":[48.73,44.42],"Europe/Warsaw":[52.25,21],"Europe/Zagreb":[45.8,15.97],"Europe/Zaporozhye":[50.43,30.52],"Europe/Zurich":[47.38,8.53],GB:[51.51,-.13],"GB-Eire":[51.51,-.13],HST:[21.31,-157.86],Hongkong:[22.28,114.15],Iceland:[64.15,-21.85],"Indian/Antananarivo":[-18.92,47.52],"Indian/Chagos":[-7.33,72.42],"Indian/Christmas":[-10.42,105.72],"Indian/Cocos":[-12.17,96.92],"Indian/Comoro":[-11.68,43.27],"Indian/Kerguelen":[-49.35,70.22],"Indian/Mahe":[-4.67,55.47],"Indian/Maldives":[4.17,73.5],"Indian/Mauritius":[-20.17,57.5],"Indian/Mayotte":[-12.78,45.23],"Indian/Reunion":[-20.87,55.47],Iran:[35.67,51.43],Israel:[31.78,35.22],Jamaica:[17.97,-76.79],Japan:[35.65,139.74],Kwajalein:[9.08,167.33],Libya:[32.9,13.18],MET:[50.83,4.33],MST:[33.45,-112.07],MST7MDT:[39.74,-104.98],"Mexico/BajaNorte":[32.53,-117.02],"Mexico/BajaSur":[23.22,-106.42],"Mexico/General":[19.4,-99.15],NZ:[-36.87,174.77],"NZ-CHAT":[-43.95,-176.55],Navajo:[39.74,-104.98],PRC:[31.23,121.47],PST8PDT:[34.05,-118.24],"Pacific/Apia":[-13.83,-171.73],"Pacific/Auckland":[-36.87,174.77],"Pacific/Bougainville":[-6.22,155.57],"Pacific/Chatham":[-43.95,-176.55],"Pacific/Chuuk":[7.42,151.78],"Pacific/Easter":[-27.15,-109.43],"Pacific/Efate":[-17.67,168.42],"Pacific/Enderbury":[-2.78,-171.72],"Pacific/Fakaofo":[-9.37,-171.23],"Pacific/Fiji":[-18.13,178.42],"Pacific/Funafuti":[-8.52,179.22],"Pacific/Galapagos":[-.9,-89.6],"Pacific/Gambier":[-23.13,-134.95],"Pacific/Guadalcanal":[-9.53,160.2],"Pacific/Guam":[13.47,144.75],"Pacific/Honolulu":[21.31,-157.86],"Pacific/Johnston":[21.31,-157.86],"Pacific/Kanton":[-2.78,-171.72],"Pacific/Kiritimati":[1.87,-157.33],"Pacific/Kosrae":[5.32,162.98],"Pacific/Kwajalein":[9.08,167.33],"Pacific/Majuro":[7.15,171.2],"Pacific/Marquesas":[-9,-139.5],"Pacific/Midway":[28.22,-177.37],"Pacific/Nauru":[-.52,166.92],"Pacific/Niue":[-19.02,-169.92],"Pacific/Norfolk":[-29.05,167.97],"Pacific/Noumea":[-22.27,166.45],"Pacific/Pago_Pago":[-14.27,-170.7],"Pacific/Palau":[7.33,134.48],"Pacific/Pitcairn":[-25.07,-130.08],"Pacific/Pohnpei":[6.97,158.22],"Pacific/Ponape":[6.97,158.22],"Pacific/Port_Moresby":[-9.5,147.17],"Pacific/Rarotonga":[-21.23,-159.77],"Pacific/Saipan":[15.2,145.75],"Pacific/Samoa":[-14.27,-170.7],"Pacific/Tahiti":[-17.53,-149.57],"Pacific/Tarawa":[1.42,173],"Pacific/Tongatapu":[-21.13,-175.2],"Pacific/Truk":[7.42,151.78],"Pacific/Wake":[19.28,166.62],"Pacific/Wallis":[-13.3,-176.17],"Pacific/Yap":[7.42,151.78],Poland:[52.25,21],Portugal:[38.72,-9.13],ROC:[25.05,121.5],ROK:[37.55,126.97],Singapore:[1.28,103.85],Turkey:[41.02,28.97],"US/Alaska":[61.22,-149.9],"US/Aleutian":[51.88,-176.66],"US/Arizona":[33.45,-112.07],"US/Central":[41.85,-87.65],"US/East-Indiana":[39.77,-86.16],"US/Eastern":[40.71,-74.01],"US/Hawaii":[21.31,-157.86],"US/Indiana-Starke":[41.3,-86.63],"US/Michigan":[42.33,-83.05],"US/Mountain":[39.74,-104.98],"US/Pacific":[34.05,-118.24],"US/Samoa":[-14.27,-170.7],"W-SU":[55.76,37.62],WET:[38.72,-9.13]};function qe(){let e=``;try{e=Intl.DateTimeFormat().resolvedOptions().timeZone||``}catch{return null}let t=Ke[e];return t?{lat:t[0],lng:t[1]}:null}var Je=Object.freeze({lat:42.5,lng:12.5,zoom:6}),X=e=>e==null||e===``?NaN:Number(e);function Ye(e){let t=X(e?.lat),n=X(e?.lng),r=X(e?.zoom);return!Number.isFinite(t)||!Number.isFinite(n)||!Number.isInteger(r)||Math.abs(t)>90||Math.abs(n)>180||r<1||r>19?null:{lat:t,lng:n,zoom:r}}function Xe({point:e=null,center:t=null,approximate:n=null,defaultView:r=null,zoom:i}){if(e)return{lat:e.lat,lng:e.lng,zoom:i,source:`state`};if(t)return{lat:t.lat,lng:t.lng,zoom:i,source:`center`};if(n)return{lat:n.lat,lng:n.lng,zoom:Math.min(i,6),source:`timezone`};let a=Ye(r);return a?{...a,source:`default`}:{...Je,source:`fallback`}}async function Ze(e,t){let n=U(`reverse`);n.searchParams.set(`format`,`json`),n.searchParams.set(`lat`,String(e)),n.searchParams.set(`lon`,String(t)),n.searchParams.set(`addressdetails`,`1`),n.searchParams.set(`zoom`,`18`);let r=await fetch(n.toString(),{headers:{"Accept-Language":document.documentElement.lang||`it`}});if(!r.ok)throw Error(`HTTP ${r.status}`);let i=await r.json(),a=i?.display_name;return typeof a!=`string`||a.trim()===``?null:{display_name:a.trim(),raw:i}}var Qe=420,$e=4;function et(e,t,n,r){r!==`search`&&(e._reverseGeocodeTimer&&clearTimeout(e._reverseGeocodeTimer),e._reverseGeocodeTimer=setTimeout(()=>{e._reverseGeocodeTimer=null,(async()=>{try{let i=await Ze(t,n);if(!i)return;e.state={...e.state||{},address:i.display_name,display_name:i.display_name,provider:`nominatim`,raw:i.raw},e.requestUpdate?.(),e.dispatchEvent(new CustomEvent(`coords-changed`,{detail:{lat:t,lng:n,latitude:t,longitude:n,address:i.display_name,display_name:i.display_name,source:`${r}-reverse`},bubbles:!0,composed:!0}))}catch(e){console.warn(`[map-events] reverse geocode failed`,e)}})()},Qe))}function Z(e,t,n,r=`manual`){if(e.readonly)return;e._isProgrammaticUpdate=!0;let i=Ge(t,n);if(!i){e._isProgrammaticUpdate=!1;return}let a=r===`search`;e._locationError=``,e.state={...e.state||{},lat:i.lat,lng:i.lng,latitude:i.lat,longitude:i.lng,...a?{}:{address:null,display_name:null}},e._shouldRecenterAfterResize=!0,e._locationError=``,e._updateMarker(i.lat,i.lng),e.dispatchEvent(new CustomEvent(`coords-changed`,{detail:{lat:i.lat,lng:i.lng,latitude:i.lat,longitude:i.lng,source:r,...a?{}:{address:null,display_name:null}},bubbles:!0,composed:!0})),et(e,i.lat,i.lng,r),window.setTimeout(()=>{e._isProgrammaticUpdate=!1},100)}function tt(e,t,n){e._map&&(e._marker?e._marker.setLatLng([t,n]):(e._marker=J.default.marker([t,n],{draggable:!e.readonly,interactive:!e.readonly,keyboard:!e.readonly,icon:oe(J.default,e.markerColor,e.markerIconUrl,e.markerLabel)}).addTo(e._map),e._marker.on(`dragend`,t=>{let n=t.target.getLatLng();Z(e,n.lat,n.lng,`dragend`)})))}function Q(e){if(!e._map)return;let t=e._lat,n=e._lng;tt(e,t,n),e._shouldRecenterAfterResize=!0,e._map.setView([t,n],Math.max(e._map.getZoom(),e.zoom)),Y(e)}function $(e){let t=e.querySelector(`.map-picker-leaflet-pane`);if(!t||e._map)return;e._layers=e._layers??{},e._currentLayer=e._currentLayer??`street`;let n=e._lat!=null&&e._lng!=null,r=e.centerLatitude!=null&&e.centerLongitude!=null,i=Xe({point:n?{lat:e._lat,lng:e._lng}:null,center:r?{lat:e.centerLatitude,lng:e.centerLongitude}:null,approximate:n||r?null:qe(),defaultView:e.defaultView,zoom:e.zoom});e._initialView=i,e._map=J.default.map(t,{center:[i.lat,i.lng],zoom:i.zoom,zoomControl:!1,attributionControl:!1,...e.readonly?{keyboard:!1,scrollWheelZoom:!1}:{}}),e._layers=Re(J.default),e._layers.street.addTo(e._map),e.readonly||e._map.on(`click`,t=>{e._lat==null&&e._map.getZoom()<10?e._map.setView(t.latlng,Math.min(e._map.getZoom()+$e,10)):Z(e,t.latlng.lat,t.latlng.lng,`click`)}),n?Q(e):!e.readonly&&e.geolocateWhenEmpty&&window.setTimeout(()=>{e._lat==null&&e._lng==null&&V(e,{showLoading:!0,auto:!0})},300),Y(e)}var nt=class extends r{static properties={state:{type:Object},zoom:{type:Number},height:{type:String},centerLatitude:{type:Number,attribute:`center-latitude`},centerLongitude:{type:Number,attribute:`center-longitude`},isLocating:{type:Boolean,state:!0},isFullscreen:{type:Boolean,state:!0},geolocateWhenEmpty:{type:Boolean,attribute:`geolocate-when-empty`},defaultView:{type:Object,attribute:`default-view`},labels:{type:Object},provider:{type:String},showSearch:{type:Boolean,attribute:`show-search`},readonly:{type:Boolean},markerIconUrl:{type:String,attribute:`marker-icon-url`},markerColor:{type:String,attribute:`marker-color`},markerLabel:{type:String,attribute:`marker-label`},searchQuery:{type:String,state:!0},searchResults:{type:Array,state:!0},showSearchResults:{type:Boolean,state:!0},isSearching:{type:Boolean,state:!0},_isProgrammaticUpdate:{type:Boolean,state:!0},_searchOpen:{type:Boolean,state:!0}};get _lat(){return We(this.state).lat}get _lng(){return We(this.state).lng}createRenderRoot(){return this}constructor(){super(),this.state=null,this.zoom=13,this.height=`400px`,this.centerLatitude=null,this.centerLongitude=null,this.isLocating=!1,this.isFullscreen=!1,this.geolocateWhenEmpty=!1,this.geolocated=!1,this.defaultView=null,this.labels={},this.provider=`osm`,this.showSearch=!0,this.readonly=!1,this.markerIconUrl=null,this.markerColor=void 0,this.markerLabel=``,this.searchQuery=``,this.searchResults=[],this.showSearchResults=!1,this.isSearching=!1,this._searchOpen=!1,this._isProgrammaticUpdate=!1,this._reverseGeocodeTimer=null,this._layers={},this._marker=null,this._map=null,this._lastMeasuredSize=null,this._debounceTimeout=null,this._boundRefreshMapSize=null,this._resizeObserver=null,this._mutationObserver=null,this._currentLayer=`street`}render(){return this.labels,e`
            <style>
                coordinate-picker-lit { display: block; width: 100%; height: 100%; min-height: 200px; }
                ${g}
                ${se}
                .map-container { min-height: 200px; }
                .map-container.is-fullscreen,
                .map-container:fullscreen { position: fixed !important; inset: 0 !important; width: 100vw !important; height: 100vh !important; border: none !important; border-radius: 0 !important; z-index: 999999 !important; }
                .map-container.is-fullscreen .map-picker-leaflet-pane,
                .map-container:fullscreen .map-picker-leaflet-pane { height: 100vh !important; }
                .layer-controls-overlay { display: flex !important; flex-direction: column !important; gap: 0.5rem !important; }
            </style>
            <div class="map-container ${this.isFullscreen?`is-fullscreen`:``}" style="--map-height: ${this.height}">
                <div class="map-picker-viewport">
                    ${d([],()=>e`<div class="map-picker-leaflet-pane" style="height: 100%;"></div>`)}
                </div>
                ${this.showSearch!==!1&&!this.readonly&&this._searchOpen?je(this,Ae):``}
                ${Fe(this)}
                <div class="loading-overlay ${this.isLocating?`active`:``}">
                    <div class="spinner"></div>
                </div>
            </div>
        `}firstUpdated(){$(this),this._boundRefreshMapSize=()=>Y(this),Ve(this),this._handleFullscreenChange=()=>{ue(this)},document.addEventListener(`fullscreenchange`,this._handleFullscreenChange),this._handleEscapeKey=e=>{e.key===`Escape`&&(this._searchOpen?K(this):this.isFullscreen&&this._toggleFullscreen())},document.addEventListener(`keydown`,this._handleEscapeKey)}disconnectedCallback(){super.disconnectedCallback(),this._reverseGeocodeTimer&&=(clearTimeout(this._reverseGeocodeTimer),null),this._map&&=(this._map.remove(),null),He(this),this._handleEscapeKey&&document.removeEventListener(`keydown`,this._handleEscapeKey),this._handleFullscreenChange&&document.removeEventListener(`fullscreenchange`,this._handleFullscreenChange)}updated(e){e.has(`state`)&&!this._isProgrammaticUpdate&&this._map&&this._lat!=null&&this._lng!=null&&Q(this)}_switchLayer(){M(this)}_toggleFullscreen(){le(this)}_zoomIn(){O(this)}_zoomOut(){k(this)}_requestGeolocation(){return V(this)}_handleMapInteraction(e,t,n){Z(this,e,t,n)}_updateMarker(e,t){tt(this,e,t)}_syncMarkerToProperties(){Q(this)}_refreshMapSize(){Y(this)}_initMap(){$(this)}_handleSearchSelection(e,t,n,r=null){let i=r&&typeof r==`object`?r:{lat:t,lng:n,latitude:t,longitude:n,address:e?.display_name||this.state?.address||``,provider:`nominatim`,raw:e};this.state={...this.state||{},...i},this._handleMapInteraction(t,n,`search`),this._map?.setView([t,n],Math.max(this._map.getZoom(),16))}setCoordinates(e,t,n=`programmatic`){this._handleMapInteraction(e,t,n),this._map?.setView([e,t],Math.max(this._map.getZoom(),this.zoom))}};typeof customElements<`u`&&!customElements.get(`coordinate-picker-lit`)&&customElements.define(`coordinate-picker-lit`,nt);