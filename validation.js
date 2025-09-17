const form = document.getElementById("passenger-login");
form.addEventListener("submit",function(event) 
{
    event.preventDefault();

    if(form.fname.value==="name" && form.email.value==="name@gmail.com" && form.password.value==="pass"){
        window.location.href = "p-profile.html";
    }
    else(
        alert("incorrect")
    )
});
