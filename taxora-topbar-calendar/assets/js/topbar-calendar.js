(function(){
    function pad(n){return n<10? '0'+n : n}

    function formatDate(d){
        const opts={weekday:'short',month:'short',day:'numeric'};
        return d.toLocaleDateString(undefined,opts);
    }

    function updateClock(){
        const now=new Date();
        const dateEl=document.getElementById('taxora-calendar-date');
        const timeEl=document.getElementById('taxora-calendar-time');
        if(dateEl) dateEl.textContent = formatDate(now);
        if(timeEl) timeEl.textContent = pad(now.getHours())+':'+pad(now.getMinutes())+':'+pad(now.getSeconds());
    }

    function buildCalendar(year,month){
        const table=document.getElementById('taxora-cal-table');
        table.innerHTML='';

        const head=document.createElement('thead');
        const hrow=document.createElement('tr');
        const days=['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
        days.forEach(d=>{const th=document.createElement('th');th.textContent=d;hrow.appendChild(th)});
        head.appendChild(hrow);
        table.appendChild(head);

        const first=new Date(year,month,1);
        const last=new Date(year,month+1,0);
        let startDay=first.getDay();

        const body=document.createElement('tbody');
        let row=document.createElement('tr');
        for(let i=0;i<startDay;i++){const td=document.createElement('td');td.className='cal-other';td.textContent='';row.appendChild(td)}

        for(let day=1;day<=last.getDate();day++){
            if(row.children.length===0) row=document.createElement('tr');
            const td=document.createElement('td');
            td.textContent=day;
            const today=new Date();
            if(day===today.getDate() && month===today.getMonth() && year===today.getFullYear()){
                td.className='cal-today';
            }
            td.addEventListener('click',function(){
                // on day click, select and close
                const toggle=document.getElementById('taxora-calendar-toggle');
                if(toggle){toggle.querySelector('#taxora-calendar-date').textContent = new Date(year,month,day).toLocaleDateString(undefined,{weekday:'short',month:'short',day:'numeric'});} 
                toggleCalendar(false);
            });
            row.appendChild(td);
            if(row.children.length===7){body.appendChild(row);row=document.createElement('tr')}
        }

        if(row.children.length>0){while(row.children.length<7){const td=document.createElement('td');td.className='cal-other';td.textContent='';row.appendChild(td)}body.appendChild(row)}
        table.appendChild(body);
    }

    function toggleCalendar(show){
        const pop=document.getElementById('taxora-calendar-popup');
        const btn=document.getElementById('taxora-calendar-toggle');
        if(!pop || !btn) return;
        const isOpen = pop.getAttribute('aria-hidden') === 'false';
        const shouldOpen = (typeof show==='boolean') ? show : !isOpen;
        pop.setAttribute('aria-hidden', shouldOpen ? 'false' : 'true');
        btn.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
    }

    document.addEventListener('DOMContentLoaded',function(){
        updateClock();
        setInterval(updateClock,1000);

        const today=new Date();
        let curYear=today.getFullYear();
        let curMonth=today.getMonth();
        buildCalendar(curYear,curMonth);
        const monthEl=document.getElementById('taxora-cal-month');
        if(monthEl) monthEl.textContent = today.toLocaleDateString(undefined,{month:'long',year:'numeric'});

        document.getElementById('taxora-calendar-toggle')?.addEventListener('click',function(e){
            e.stopPropagation();
            toggleCalendar();
        });

        document.getElementById('taxora-cal-prev')?.addEventListener('click',function(e){
            e.stopPropagation();
            curMonth--; if(curMonth<0){curMonth=11;curYear--}
            buildCalendar(curYear,curMonth);
            document.getElementById('taxora-cal-month').textContent = new Date(curYear,curMonth,1).toLocaleDateString(undefined,{month:'long',year:'numeric'});
        });

        document.getElementById('taxora-cal-next')?.addEventListener('click',function(e){
            e.stopPropagation();
            curMonth++; if(curMonth>11){curMonth=0;curYear++}
            buildCalendar(curYear,curMonth);
            document.getElementById('taxora-cal-month').textContent = new Date(curYear,curMonth,1).toLocaleDateString(undefined,{month:'long',year:'numeric'});
        });

        // close when clicking outside
        document.addEventListener('click',function(ev){
            const pop=document.getElementById('taxora-calendar-popup');
            const btn=document.getElementById('taxora-calendar-toggle');
            if(!pop || !btn) return;
            const target=ev.target;
            if(!pop.contains(target) && !btn.contains(target)){
                pop.setAttribute('aria-hidden','true');
                btn.setAttribute('aria-expanded','false');
            }
        });
    });
})();
