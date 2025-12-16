// Small helpers for dashboard/report pages
document.addEventListener('DOMContentLoaded', function(){
    // Optional: animate number counts for badges
    document.querySelectorAll('.badge-gradient').forEach(function(el){
        const val = parseInt(el.textContent || '0',10);
        if (!isNaN(val) && val>0){
            let start = 0; const dur = 500; const step = Math.max(1, Math.floor(val/20));
            const id = setInterval(function(){
                start += step; if (start>=val){ el.textContent = val; clearInterval(id); } else el.textContent = start;
            }, Math.max(10, Math.floor(dur/20)));
        }
    });
});

// Confirmation modal handling for delete forms
document.addEventListener('DOMContentLoaded', function(){
    const confirmModalEl = document.getElementById('confirmDeleteModal');
    if (!confirmModalEl) return;
    const confirmModal = new bootstrap.Modal(confirmModalEl);
    let currentForm = null;

    document.querySelectorAll('form[data-confirm-delete]').forEach(function(form){
        form.addEventListener('submit', function(e){
            e.preventDefault();
            currentForm = form;
            const itemName = form.getAttribute('data-item-name') || '';
            confirmModalEl.querySelector('.item-name').textContent = itemName;
            confirmModal.show();
        });
    });

    const btn = document.getElementById('confirmDeleteBtn');
    if (btn) {
        btn.addEventListener('click', function(){
            if (currentForm) currentForm.submit();
        });
    }
});

// Function to toggle password visibility
function togglePasswordVisibility(inputId) {
    const input = document.getElementById(inputId);
    const button = input.nextElementSibling;
    const icon = button.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
