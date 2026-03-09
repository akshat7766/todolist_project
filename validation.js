const button = document.querySelector(".button");

document.querySelector(".name").addEventListener("input",()=>{
   let nameinput = document.querySelector(".name").value;
if(nameinput == ""){
    document.querySelector(".nameErr").innerHTML="name is requierd *";
}else{
    document.querySelector(".nameErr").innerHTML="";
}

});


document.querySelector(".email").addEventListener("input",()=>{
    let emailinput = document.querySelector(".email").value;
    if(emailinput == ""){
      document.querySelector(".emailErr").innerHTML="email is requierd *";
    }else if( !emailinput.includes("@") || !emailinput.includes(".") ){
       document.querySelector(".emailErr").innerHTML="* and @ must be required !";
    }else{
         document.querySelector(".emailErr").innerHTML="";
    }
})


document.querySelector(".phone").addEventListener("input",()=>{
    let phoneinput = document.querySelector(".phone").value;
    if(phoneinput ==""){
        document.querySelector(".phoneErr").innerHTML="phone no must be required *";
    }else if(phoneinput.length !=10){
         document.querySelector(".phoneErr").innerHTML="phone no must be 10 digits";
    }else{
         document.querySelector(".phoneErr").innerHTML="";
    }
})


document.querySelector(".pass").addEventListener("input",()=>{
 let passinput = document.querySelector(".pass").value;
 if(passinput == ""){
    document.querySelector(".passErr").innerHTML="password is requierd *";
 }else {
    document.querySelector(".passErr").innerHTML="";
 }


 document.querySelector(".confirm").addEventListener("input",()=>{
     let passinput = document.querySelector(".pass").value.trim();
    let confirminput = document.querySelector(".confirm").value.trim();

    if(confirminput == ""){
         document.querySelector(".confirmErr").innerHTML="confirm password is requierd *";
    }else if( passinput !== confirminput){
        document.querySelector(".confirmErr").innerHTML="password do not match";
    }else{
         document.querySelector(".confirmErr").innerHTML="";
    }
 })
});





document.querySelector(".form").addEventListener("submit",(event)=>{

      event.preventDefault()
    validation();

});

function validation(){
const nameinput = document.querySelector(".name").value;
 const emailinput = document.querySelector(".email").value;
 const phoneinput = document.querySelector(".phone").value;
 const passinput = document.querySelector(".pass").value;
 const confirminput = document.querySelector(".confirm").value;

let isvalid = true;
if(nameinput == ""){
    document.querySelector(".nameErr").innerHTML="name is requierd *";
    isvalid = false;
}else{
    document.querySelector(".nameErr").innerHTML="";
}


if(emailinput == ""){
      document.querySelector(".emailErr").innerHTML="email is requierd *";
       isvalid = false;
    }else if( !emailinput.includes("@") || !emailinput.includes(".") ){
       document.querySelector(".emailErr").innerHTML="* and @ must be required !";
        isvalid = false;
    }else{
         document.querySelector(".emailErr").innerHTML="";
    }



     if(phoneinput ==""){
        document.querySelector(".phoneErr").innerHTML="phone no must be required *";
         isvalid = false;
    }else if(phoneinput.length !=10){
         document.querySelector(".phoneErr").innerHTML="phone no must be 10 digits";
          isvalid = false;
    }else{
         document.querySelector(".phoneErr").innerHTML="";
    }


    if(passinput == ""){
    document.querySelector(".passErr").innerHTML="password is requierd *";
     isvalid = false;
 }else {
    document.querySelector(".passErr").innerHTML="";
 }



 if(confirminput == ""){
         document.querySelector(".confirmErr").innerHTML="confirm password is requierd *";
          isvalid = false;
    }else if( passinput !== confirminput){
        document.querySelector(".confirmErr").innerHTML="password do not match";
         isvalid = false;
    }else{
         document.querySelector(".confirmErr").innerHTML="";
    }


    if(isvalid){
        document.querySelector(".form").submit();
    }


}




// login form validation 



