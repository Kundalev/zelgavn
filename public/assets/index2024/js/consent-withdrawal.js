(function(window,document){
    'use strict';
    function init(){
        var dialog=document.getElementById('pd-withdraw-dialog');
        if(!dialog||typeof dialog.showModal!=='function'){return;}
        document.querySelectorAll('[data-pd-withdraw-open]').forEach(function(button){button.hidden=false;});
        var opener=null,previousOverflow=null;
        var form=dialog.querySelector('[data-pd-withdraw-form]');
        var button=document.getElementById('pd-withdraw-submit');
        var status=document.getElementById('pd-withdraw-unavailable');
        var inFlight=false;
        function open(source){
            if(dialog.open){return;}
            opener=source&&typeof source.focus==='function'?source:document.querySelector('[data-pd-withdraw-open]');
            previousOverflow=document.documentElement.style.overflow;
            dialog.showModal();document.documentElement.style.overflow='hidden';
        }
        document.addEventListener('click',function(event){
            var control=event.target.closest('[data-pd-withdraw-open]');
            var link=event.target.closest('a[href="/pages/privacy_policy#withdraw-consent"]');
            if(link&&(event.defaultPrevented||event.button!==0||event.ctrlKey||event.metaKey||event.shiftKey||event.altKey)){return;}
            if(control||(link&&window.location.pathname==='/pages/privacy_policy')){event.preventDefault();open(control||link);}
        });
        dialog.querySelector('[data-pd-withdraw-close]').addEventListener('click',function(){dialog.close();});
        dialog.addEventListener('click',function(event){
            if(event.target!==dialog){return;}
            var rect=dialog.getBoundingClientRect();
            if(event.clientX<rect.left||event.clientX>rect.right||event.clientY<rect.top||event.clientY>rect.bottom){dialog.close();}
        });
        dialog.addEventListener('close',function(){
            if(previousOverflow!==null){document.documentElement.style.overflow=previousOverflow;previousOverflow=null;}
            if(opener&&document.contains(opener)){opener.focus({preventScroll:true});}
        });
        function showStatus(message,state){
            status.textContent=message;status.hidden=false;status.dataset.state=state;
            status.setAttribute('role',state==='error'?'alert':'status');
            if(state!=='pending'&&dialog.open){status.focus();}
        }
        form.addEventListener('submit',async function(event){
            event.preventDefault();event.stopImmediatePropagation();
            if(inFlight){return;}
            if(form.getAttribute('data-delivery-enabled')!=='1'){
                showStatus('Отправка временно недоступна. Направьте отзыв на dpo@a-100.by.','error');return;
            }
            if(!form.reportValidity()){return;}
            var payload=new URLSearchParams(new FormData(form));
            var controls=Array.prototype.map.call(form.querySelectorAll('input,select,textarea,button'),function(control){
                var state={element:control,disabled:control.disabled};control.disabled=true;return state;
            });
            inFlight=true;form.setAttribute('aria-busy','true');
            showStatus('Отправляем обращение…','pending');
            var aborter=new AbortController();
            var timer=window.setTimeout(function(){aborter.abort();},20000);
            try{
                var response=await window.fetch(form.action,{method:'POST',body:payload,credentials:'same-origin',
                    headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},signal:aborter.signal});
                var data=await response.json().catch(function(){return null;});
                if(!response.ok||!data||data.result!==true){
                    var message='Не удалось подтвердить отправку. Попробуйте позже или напишите на dpo@a-100.by.';
                    if(response.status===419){message='Сессия устарела. Обновите страницу или направьте отзыв на dpo@a-100.by.';}
                    else if(response.status===429){message='Слишком много попыток. Попробуйте позже или напишите на dpo@a-100.by.';}
                    else if(data&&data.errors){
                        var key=Object.keys(data.errors)[0];
                        if(key&&Array.isArray(data.errors[key])&&typeof data.errors[key][0]==='string'){message=data.errors[key][0];}
                    }else if(data&&typeof data.message==='string'){message=data.message;}
                    showStatus(message,'error');
                }else{
                    form.reset();
                    showStatus(typeof data.message==='string'?data.message:'Отзыв направлен ответственному. Это не подтверждение удаления данных.','success');
                }
            }catch(error){
                showStatus('Не удалось подтвердить отправку. Данные остались в форме. Попробуйте позже или напишите на dpo@a-100.by.','error');
            }finally{
                window.clearTimeout(timer);controls.forEach(function(state){state.element.disabled=state.disabled;});
                inFlight=false;form.setAttribute('aria-busy','false');
            }
        });
        function openFromHash(){if(window.location.hash==='#withdraw-consent'){open(null);}}
        window.addEventListener('hashchange',openFromHash);openFromHash();
    }
    if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',init);}else{init();}
})(window,document);
