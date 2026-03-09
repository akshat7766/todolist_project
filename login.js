let username = document.querySelector(".username");
let password = document.querySelector(".pass");

username.addEventListener("input",()=>{
let value = username.value;

if(value == ""){
document.querySelector(".usernameErr").innerHTML="username is required *";
document.querySelector(".usernameErr").style.color="red";
}else{
document.querySelector(".usernameErr").innerHTML="";
}

});

password.addEventListener("input",()=>{
let value = password.value;

if(value == ""){
document.querySelector(".passwordErr").innerHTML="password is required *";
document.querySelector(".passwordErr").style.color="red";
}else{
document.querySelector(".passwordErr").innerHTML="";
}

});

document.querySelector(".form").addEventListener("submit",(e)=>{
     e.preventDefault();

let username = document.querySelector(".username").value;
let password = document.querySelector(".pass").value;

let isvalid = true;

if(username == ""){
document.querySelector(".usernameErr").innerHTML="username is required *";
isvalid = false;
}else{
document.querySelector(".usernameErr").innerHTML="";
}

if(password == ""){
document.querySelector(".passwordErr").innerHTML="password is required *";
isvalid = false;
}else{
document.querySelector(".passwordErr").innerHTML="";
}

if(isvalid){
     document.querySelector(".form").submit();
}

});