/* Motion uses transforms and opacity; every navigation keeps its real URL. */
(() => {
    const preference = matchMedia('(prefers-reduced-motion: reduce)');
    const finePointer = matchMedia('(hover: hover) and (pointer: fine)');
    const deck = document.querySelector('.calendar-deck');
    const matrix = document.querySelector('.matrix');
    const ambient = document.querySelector('.ambient');
    const running = new Set();
    function play(element, frames, options) {
        if (!element || preference.matches || !element.animate) return;
        const animation = element.animate(frames, options);
        running.add(animation);
        animation.finished.catch(() => {}).finally(() => running.delete(animation));
        return animation;
    }
    const ease = 'cubic-bezier(.16,1,.3,1)';
    const scan = document.createElement('div');
    scan.className = 'matrix-scan';
    scan.setAttribute('aria-hidden','true');
    matrix.append(scan);
    function scanMatrix() {
        play(scan, [{transform:'translateY(-100%)',opacity:0},{opacity:.65,offset:.15},{transform:`translateY(${matrix.clientHeight}px)`,opacity:0}], {duration:950,easing:'ease-in-out'});
    }
    function boot() {
        if (preference.matches) return;
        [document.querySelector('.navigation'), deck, document.querySelector('.telemetry')].forEach((panel,index) => {
            play(panel,[{opacity:0,transform:'translateY(16px)',filter:'blur(4px)'},{opacity:1,transform:'translateY(0)',filter:'blur(0)'}],{duration:650,delay:index*90,easing:ease,fill:'backwards'});
        });
        document.querySelectorAll('.date-cell').forEach((cell,index) => {
            play(cell,[{opacity:0,transform:'scale(.88)'},{opacity:1,transform:'scale(1)'}],{duration:470,delay:120+Math.floor(index/7)*65+(index%7)*22,easing:ease,fill:'backwards'});
        });
        play(document.querySelector('.deck-heading h1'),[{opacity:0,transform:'translateY(20px) rotateX(-35deg)'},{opacity:1,transform:'translateY(0) rotateX(0)'}],{duration:800,easing:ease});
        scanMatrix();
    }
    const lockAnimations = new Map();
    window.orbitMotion = {
        lock(button) {
            if (preference.matches) return;
            for (const animation of lockAnimations.values()) animation.cancel();
            lockAnimations.clear();
            const pulse = document.createElement('span');
            pulse.className='lock-wave';
            pulse.setAttribute('aria-hidden','true');
            button.append(pulse);
            const wave = play(pulse,[{transform:'translate(-50%,-50%) scale(.15)',opacity:.9},{transform:'translate(-50%,-50%) scale(2.2)',opacity:0}],{duration:650,easing:'ease-out'});
            if (wave) wave.finished.catch(()=>{}).finally(()=>pulse.remove()); else pulse.remove();
            const targets = [
                [button,[{clipPath:'inset(12%)'},{clipPath:'inset(0%)'}]],
                [document.querySelector('.coordinate-date'),[{transform:'translateY(8px)',opacity:.25},{transform:'translateY(0)',opacity:1}]],
                [document.querySelector('.radar-center'),[{transform:'scale(.65) rotate(-70deg)'},{transform:'scale(1) rotate(0)'}]]
            ];
            targets.forEach(([element,frames])=>{
                const animation=play(element,frames,{duration:450,easing:ease});
                if(animation)lockAnimations.set(element,animation);
            });
        }
    };
    // Brief departure motion, then normal PHP navigation. Modified clicks stay native.
    let departing = false;
    let navigationTimer;
    function depart(url) {
        if(departing)return;
        departing=true;
        scanMatrix();
        play(deck,[{opacity:1,transform:'translateX(0)'},{opacity:0,transform:'translateX(-24px)'}],{duration:230,easing:'ease-in',fill:'forwards'});
        navigationTimer=setTimeout(()=>location.assign(url),230);
    }
    document.querySelectorAll('.paging a, .month-list a, .now-link').forEach(link=>{
        link.addEventListener('click',event=>{
            if(preference.matches || event.defaultPrevented || event.button!==0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || link.target || link.hasAttribute('download'))return;
            if(link.getAttribute('aria-current'))return;
            event.preventDefault();depart(link.href);
        });
    });
    let frame = 0;
    let x=0,y=0;
    window.addEventListener('pointermove',event=>{
        if(preference.matches || !finePointer.matches)return;
        x=event.clientX;y=event.clientY;
        if(frame)return;
        frame=requestAnimationFrame(()=>{
            ambient.style.setProperty('--pointer-x',x+'px');
            ambient.style.setProperty('--pointer-y',y+'px');
            ambient.style.setProperty('--drift-x',((x/innerWidth-.5)*18)+'px');
            ambient.style.setProperty('--drift-y',((y/innerHeight-.5)*18)+'px');
            frame=0;
        });
    },{passive:true});
    preference.addEventListener('change',()=>{
        if(preference.matches){running.forEach(animation=>animation.cancel());ambient.removeAttribute('style');}
    });
    window.addEventListener('pageshow',event=>{
        if(event.persisted){clearTimeout(navigationTimer);departing=false;running.forEach(animation=>animation.cancel());}
    });
    boot();
})();
