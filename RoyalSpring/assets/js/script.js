/* ======================================
   ROYAL SPRING RESIDENCE
   SCRIPT.JS
====================================== */


/* ==========================
   SHOW / HIDE PASSWORD
========================== */

function lihatPassword(){

    let password=document.getElementById("password");
    let icon=document.getElementById("iconPassword");

    if(password.type==="password"){

        password.type="text";
        icon.className="fa-solid fa-eye-slash";

    }else{

        password.type="password";
        icon.className="fa-solid fa-eye";

    }

}


/* ==========================
   HARGA OTOMATIS
========================== */

function pilihHarga(){

    let tipe=document.getElementById("tipe");

    let harga=document.getElementById("harga");

    if(!tipe || !harga){

        return;

    }

    switch(tipe.value){

        case "36":

            harga.value=250000000;

        break;

        case "45":

            harga.value=350000000;

        break;

        case "60":

            harga.value=500000000;

        break;

        case "90":

            harga.value=650000000;

        break;

        default:

            harga.value="";

    }

}


/* ==========================
   PENCARIAN DATA
========================== */

function cariData(){

    let input=document.getElementById("cari");

    if(!input){

        return;

    }

    let filter=input.value.toUpperCase();

    let tabel=document.getElementById("tabelRumah");

    let tr=tabel.getElementsByTagName("tr");

    for(let i=1;i<tr.length;i++){

        let tampil=false;

        let td=tr[i].getElementsByTagName("td");

        for(let j=0;j<td.length;j++){

            if(td[j]){

                let txt=td[j].textContent || td[j].innerText;

                if(txt.toUpperCase().indexOf(filter)>-1){

                    tampil=true;

                }

            }

        }

        tr[i].style.display=tampil?"":"none";

    }

}


/* ==========================
   KONFIRMASI HAPUS
========================== */

function konfirmasiHapus(url){

    Swal.fire({

        title:'Hapus Data?',

        text:'Data rumah akan dihapus!',

        icon:'warning',

        showCancelButton:true,

        confirmButtonColor:'#dc3545',

        cancelButtonColor:'#198754',

        confirmButtonText:'Ya, Hapus',

        cancelButtonText:'Batal'

    }).then((result)=>{

        if(result.isConfirmed){

            window.location=url;

        }

    });

}


/* ==========================
   KONFIRMASI LOGOUT
========================== */

function logout(url){

    Swal.fire({

        title:'Logout?',

        text:'Anda akan keluar dari dashboard.',

        icon:'question',

        showCancelButton:true,

        confirmButtonColor:'#198754',

        cancelButtonColor:'#dc3545',

        confirmButtonText:'Logout',

        cancelButtonText:'Batal'

    }).then((result)=>{

        if(result.isConfirmed){

            window.location=url;

        }

    });

}

/* ======================================
   VALIDASI LOGIN
====================================== */

function validasiLogin(){

    let username=document.getElementById("username");
    let password=document.getElementById("password");

    if(username && username.value.trim()==""){

        Swal.fire({
            icon:'warning',
            title:'Username Kosong',
            text:'Silakan masukkan username.'
        });

        username.focus();
        return false;
    }

    if(password && password.value.trim()==""){

        Swal.fire({
            icon:'warning',
            title:'Password Kosong',
            text:'Silakan masukkan password.'
        });

        password.focus();
        return false;
    }

    return true;

}


/* ======================================
   LOADING LOGIN
====================================== */

function loadingLogin(){

    Swal.fire({

        title:'Sedang Login...',

        html:'Mohon tunggu sebentar',

        allowOutsideClick:false,

        didOpen:()=>{

            Swal.showLoading();

        }

    });

}


/* ======================================
   SCROLL HALUS MENU
====================================== */

document.addEventListener("DOMContentLoaded",function(){

    const links=document.querySelectorAll('a[href^="#"]');

    links.forEach(function(link){

        link.addEventListener("click",function(e){

            e.preventDefault();

            const tujuan=document.querySelector(this.getAttribute("href"));

            if(tujuan){

                tujuan.scrollIntoView({

                    behavior:"smooth"

                });

            }

        });

    });

});


/* ======================================
   ANIMASI CARD
====================================== */

window.addEventListener("load",function(){

    const cards=document.querySelectorAll(".card");

    cards.forEach(function(card,index){

        card.style.opacity="0";
        card.style.transform="translateY(30px)";

        setTimeout(function(){

            card.style.transition="0.6s";
            card.style.opacity="1";
            card.style.transform="translateY(0px)";

        },index*150);

    });

});


/* ======================================
   BACK TO TOP
====================================== */

window.onscroll=function(){

    let tombol=document.getElementById("btnTop");

    if(!tombol){

        return;

    }

    if(document.body.scrollTop>300 ||

       document.documentElement.scrollTop>300){

        tombol.style.display="block";

    }else{

        tombol.style.display="none";

    }

}


function kembaliKeAtas(){

    window.scrollTo({

        top:0,

        behavior:"smooth"

    });

}


/* ======================================
   FORMAT RUPIAH
====================================== */

function formatRupiah(angka){

    return new Intl.NumberFormat('id-ID',{

        style:'currency',

        currency:'IDR',

        minimumFractionDigits:0

    }).format(angka);

}


/* ======================================
   PESAN BERHASIL
====================================== */

function sukses(pesan){

    Swal.fire({

        icon:'success',

        title:'Berhasil',

        text:pesan,

        timer:1800,

        showConfirmButton:false

    });

}


/* ======================================
   PESAN GAGAL
====================================== */

function gagal(pesan){

    Swal.fire({

        icon:'error',

        title:'Terjadi Kesalahan',

        text:pesan

    });

}