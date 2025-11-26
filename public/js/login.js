document.getElementById('loginForm').addEventListener('submit', async (e)=>{
    e.preventDefault();

    const data = {
        username: document.getElementById('username').value.trim(),
        password: document.getElementById('password').value.trim()
    };

    const res = await fetch('/my-appointments/api/login.php', {
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify(data)
    });

    const json = await res.json();
    const msg = document.getElementById('msg');

    if(json.success){
        msg.style.color = "green";
        msg.textContent = "Acceso correcto...";
        setTimeout(()=>{
            window.location.href = "index.php";
        }, 800);
    } else {
        msg.style.color = "red";
        msg.textContent = json.error;
    }
});
