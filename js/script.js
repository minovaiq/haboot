document.addEventListener('DOMContentLoaded', function() {
    const buyBtns = document.querySelectorAll('form button[name="order"]');
    buyBtns.forEach(btn => {
        btn.addEventListener('click', function(){
            setTimeout(()=>{ alert('🎉 تم إرسال طلبك للبوت!'); }, 100);
        });
    });
});