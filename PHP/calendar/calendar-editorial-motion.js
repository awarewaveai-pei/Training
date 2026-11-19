/* DAYFORM motion: paper reveals, ink rings and a gently floating illustration. */
(() => {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const pointer = matchMedia('(hover: hover) and (pointer: fine)');
    const running = new Set();
    const latest = new Map();
    const ease = 'cubic-bezier(.16,1,.3,1)';
    function animate(element,frames,options,replace=false) {
        if (!element || reduced.matches || !element.animate) return;
        if(replace)latest.get(element)?.cancel();
        const animation = element.animate(frames,options);
        running.add(animation);
        if(replace)latest.set(element,animation);
        animation.finished.catch(()=>{}).finally(()=>{
            running.delete(animation);
            if(latest.get(element)===animation)latest.delete(element);
        });
        return animation;
    }
    const panel = document.querySelector('.month-panel');
    const workspace = document.querySelector('.workspace');
    const illustration = document.querySelector('.orbital-art');
    // The page remains visible if scripting or animation support is unavailable.
    [document.querySelector('.intro h1'),document.querySelector('.intro-copy'),workspace,document.querySelector('.jump-bar')].forEach((element,i)=>{
        animate(element,[{opacity:0,transform:'translateY(20px)'},{opacity:1,transform:'translateY(0)'}],{duration:750,delay:i*90,easing:ease,fill:'backwards'});
    });
    document.querySelectorAll('.date-cell').forEach((button,i)=>{
        animate(button,[{opacity:0,transform:'translateY(10px) scale(.85)'},{opacity:1,transform:'translateY(0) scale(1)'}],{duration:500,delay:130+Math.floor(i/7)*50+(i%7)*23,easing:ease,fill:'backwards'});
        button.addEventListener('click',()=>{
            if(reduced.matches)return;
            const ring=document.createElement('i');
            ring.className='ink-ring';ring.setAttribute('aria-hidden','true');button.append(ring);
            const pulse=animate(ring,[{opacity:.65,transform:'translate(-50%,-50%) scale(.6)'},{opacity:0,transform:'translate(-50%,-50%) scale(2)'}],{duration:750,easing:'ease-out'});
            if(pulse)pulse.finished.catch(()=>{}).finally(()=>ring.remove());else ring.remove();
            animate(document.getElementById('selected-day'),[{opacity:.15,transform:'perspective(500px) rotateX(-40deg) translateY(10px)'},{opacity:1,transform:'perspective(500px) rotateX(0) translateY(0)'}],{duration:580,easing:ease},true);
            animate(document.getElementById('selected-label'),[{opacity:.1,transform:'translateX(9px)'},{opacity:1,transform:'translateX(0)'}],{duration:500,easing:ease},true);
        });
    });
    const sheen=document.createElement('div');sheen.className='paper-sheen';sheen.setAttribute('aria-hidden','true');workspace.append(sheen);
    animate(sheen,[{transform:'translateX(-130%)',opacity:0},{opacity:.6,offset:.35},{transform:'translateX(180%)',opacity:0}],{duration:1400,delay:200,easing:'ease-in-out'});
    let leaving=false,timer;
    function depart(url){
        if(leaving)return;leaving=true;
        animate(panel,[{opacity:1,transform:'perspective(1000px) rotateY(0)'},{opacity:.1,transform:'perspective(1000px) rotateY(-14deg) translateX(-15px)'}],{duration:260,easing:'ease-in',fill:'forwards'});
        timer=setTimeout(()=>location.assign(url),260);
    }
    document.querySelectorAll('.month-actions a').forEach(link=>link.addEventListener('click',event=>{
        if(reduced.matches||event.defaultPrevented||event.button!==0||event.metaKey||event.ctrlKey||event.shiftKey||event.altKey||link.target)return;
        event.preventDefault();depart(link.href);
    }));
    const form=document.querySelector('.jump-bar form');
    form.addEventListener('submit',event=>{
        if(reduced.matches||event.defaultPrevented)return;
        event.preventDefault();
        const url=new URL(form.action,location.href);
        url.search=new URLSearchParams(new FormData(form)).toString();
        depart(url.href);
    });
    let raf=0,x=0,y=0;
    window.addEventListener('pointermove',event=>{
        if(reduced.matches||!pointer.matches)return;
        x=(event.clientX/innerWidth-.5)*12;y=(event.clientY/innerHeight-.5)*10;
        if(raf)return;
        raf=requestAnimationFrame(()=>{
            illustration.style.setProperty('--art-x',x+'px');
            illustration.style.setProperty('--art-y',y+'px');raf=0;
        });
    },{passive:true});
    reduced.addEventListener('change',()=>{
        if(reduced.matches){running.forEach(animation=>animation.cancel());illustration.removeAttribute('style');}
    });
    window.addEventListener('pageshow',event=>{
        if(event.persisted){clearTimeout(timer);leaving=false;running.forEach(animation=>animation.cancel());}
    });
})();
