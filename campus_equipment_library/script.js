document.addEventListener("DOMContentLoaded",function(){
document.querySelectorAll("form").forEach(function(form){
form.addEventListener("submit",function(event){
let valid=true;
form.querySelectorAll("[required]").forEach(function(field){
field.setCustomValidity("");
if(!field.value.trim()){field.setCustomValidity("Please complete this field.");valid=false;}
});
const p=form.querySelector("#password"), c=form.querySelector("#confirm_password");
if(p && p.value && p.value.length<8){p.setCustomValidity("Password must contain at least 8 characters.");valid=false;}
if(p && c && p.value!==c.value){c.setCustomValidity("Passwords do not match.");valid=false;}
if(!valid){event.preventDefault();form.reportValidity();}
});
});
});