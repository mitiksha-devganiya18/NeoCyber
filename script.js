/*=========================================
        COMPUTER DETAILS
=========================================*/

const computers = {

    "PC-02":{

        status:"Occupied",
        os:"Windows 10 Pro",
        session:"09:15 AM - 10:15 AM",
        time:"25 Minutes",

        software:[
            "MS Office",
            "Google Chrome",
            "Photoshop",
            "VS Code",
            "Tally ERP"
        ],

        cpu:"Intel Core i5-12400",
        ram:"16 GB DDR4",
        storage:"512 GB SSD",
        internet:"100 Mbps"

    },

    "PC-04":{

        status:"Occupied",
        os:"Windows 11",
        session:"10:00 AM - 11:00 AM",
        time:"45 Minutes",

        software:[
            "Illustrator",
            "Photoshop",
            "CorelDRAW"
        ],

        cpu:"Intel Core i7",
        ram:"16 GB",
        storage:"1 TB SSD",
        internet:"200 Mbps"

    },

    "PC-06":{

        status:"Occupied",
        os:"Windows 10",

        session:"11:30 AM - 12:30 PM",

        time:"35 Minutes",

        software:[
            "MS Office",
            "Chrome",
            "Tally"
        ],

        cpu:"Intel Core i5",

        ram:"8 GB",

        storage:"256 GB SSD",

        internet:"100 Mbps"

    },
"PC-09":{
status:"Occupied",
os:"Windows 11",
session:"01:00 PM - 02:00 PM",
time:"55 Minutes",
software:["Photoshop","CorelDRAW","Illustrator"],
cpu:"Intel Core i7",
ram:"16 GB",
storage:"1 TB SSD",
internet:"200 Mbps"
},

"PC-12":{
status:"Occupied",
os:"Windows 10",
session:"02:00 PM - 03:00 PM",
time:"30 Minutes",
software:["Tally ERP","Chrome","PDF Reader"],
cpu:"Intel Core i5",
ram:"8 GB",
storage:"512 GB SSD",
internet:"100 Mbps"
},

"PC-14":{
status:"Occupied",
os:"Windows 11",
session:"03:00 PM - 04:00 PM",
time:"50 Minutes",
software:["Photoshop","Illustrator","CorelDRAW"],
cpu:"Intel Core i7",
ram:"16 GB",
storage:"1 TB SSD",
internet:"200 Mbps"
},

"PC-16":{
status:"Occupied",
os:"Windows 10 Pro",
session:"04:00 PM - 05:00 PM",
time:"15 Minutes",
software:["MS Office","Chrome","VLC Player"],
cpu:"Intel Core i5",
ram:"8 GB",
storage:"256 GB SSD",
internet:"100 Mbps"
},

"PC-18":{
status:"Occupied",
os:"Ubuntu Linux",
session:"05:00 PM - 06:00 PM",
time:"1 Hour 10 Minutes",
software:["VS Code","Python","Node JS"],
cpu:"AMD Ryzen 5",
ram:"16 GB",
storage:"512 GB SSD",
internet:"300 Mbps"
}

};


/*=========================================
        SELECT ELEMENTS
=========================================*/

const modal = document.getElementById("computerModal");

const closeBtn = document.querySelector(".close-btn");

const closeModal = document.querySelector(".close-modal");

const openButtons = document.querySelectorAll(".openModal");


/*=========================================
        OPEN MODAL
=========================================*/

openButtons.forEach((button)=>{

button.addEventListener("click",function(){

const card=this.closest(".computer-card");

const pc=card.querySelector("h2").innerText;

const data=computers[pc];

if(!data){

alert("No details found.");

return;

}

/*======================
Fill Popup
======================*/

document.getElementById("modalPcName").innerHTML=pc;

document.getElementById("modalStatus").innerHTML=data.status;

document.getElementById("modalStatusText").innerHTML=data.status;

document.getElementById("modalOS").innerHTML=data.os;

document.getElementById("modalSession").innerHTML=data.session;

document.getElementById("modalTime").innerHTML=data.time;

document.getElementById("modalCPU").innerHTML=data.cpu;

document.getElementById("modalRAM").innerHTML=data.ram;

document.getElementById("modalStorage").innerHTML=data.storage;

document.getElementById("modalInternet").innerHTML=data.internet;


/*======================
Software
======================*/

const software=document.querySelector(".software-list-popup");

software.innerHTML="";

data.software.forEach((item)=>{

software.innerHTML+=`

<span>${item}</span>

`;

});


modal.style.display="flex";

});

});


/*=========================================
        CLOSE BUTTON
=========================================*/

closeBtn.onclick=function(){

modal.style.display="none";

}


/*=========================================
        CLOSE MODAL BUTTON
=========================================*/

closeModal.onclick=function(){

modal.style.display="none";

}


/*=========================================
        CLICK OUTSIDE
=========================================*/

window.onclick=function(e){

if(e.target==modal){

modal.style.display="none";

}

}


/*=========================================
        ESC KEY
=========================================*/

document.addEventListener("keydown",function(e){

if(e.key==="Escape"){

modal.style.display="none";

}

});