const form = document.getElementById("driver-login");
form.addEventListener("submit",function(event) 
{
    event.preventDefault();

    if(form.fname.value==="driver" && form.email.value==="driver@gmail.com" && form.adhaar.value==="0987" && form.license.value=="mh02" && form.password.value==="1234"){
        window.location.href = "d-profile.html";
    }
    else(
        alert("incorrect")
    )
});