@extends('layouts.page')

@section('title', 'Tentang')

@section('page-title', 'TENTANG KAMI')

@section('content')
    <section class="wrapper-white-2">
        <div class="tentang" data-aos="fade-up">
            <div class="left">
                <h1>DAPUR RASA</h1>
                <p><strong>Dapur Rasa hadir untuk menghadirkan kelezatan masakan khas Indonesia dengan cita rasa autentik
                        dan kualitas terbaik. Setiap hidangan diolah menggunakan bahan-bahan segar serta rempah pilihan
                        untuk menciptakan rasa yang lezat dan menggugah selera.</strong></p>
                <p>Kami berkomitmen memberikan pengalaman bersantap yang nyaman melalui pelayanan yang ramah, suasana yang
                    hangat, dan menu yang beragam. Dapur Rasa menjadi tempat yang tepat untuk menikmati hidangan bersama
                    keluarga, teman, maupun orang terdekat.</p>
            </div>
            <div class="right">
                <img src="{{ asset('images/image-2.jpg') }}" alt="Tentang">
                <img src="{{ asset('images/image-3.jpg') }}" alt="Tentang">
            </div>
        </div>
    </section>
    <section class="wrapper-white-1" style="padding: 100px 20px 50px 20px">
        <div class="visi" data-aos="fade-up">
            <div class="left">
                <img src="{{ asset('images/image-4.jpg') }}" alt="Tentang">
                <img src="{{ asset('images/image-5.jpg') }}" alt="Tentang">
            </div>
            <div class="right">
                <h1>VISI</h1>
                <p>Menjadi restoran pilihan yang menghadirkan cita rasa khas Indonesia dengan kualitas terbaik, pelayanan
                    yang ramah, serta pengalaman bersantap yang berkesan. Kami berkomitmen untuk melestarikan kekayaan
                    kuliner Nusantara agar dapat dinikmati oleh semua kalangan, baik saat ini maupun di masa mendatang.</p>
            </div>
        </div>
    </section>
    <section class="wrapper-white-1" style="padding: 50px 20px 100px 20px">
        <div class="misi" data-aos="fade-up">
            <div class="left">
                <h1>MISI</h1>
                <p>Dapur Rasa berkomitmen menyajikan hidangan khas Indonesia menggunakan bahan-bahan segar dan berkualitas,
                    menghadirkan pelayanan yang ramah serta profesional, menjaga cita rasa autentik di setiap sajian, dan
                    menciptakan suasana yang nyaman agar setiap kunjungan menjadi pengalaman kuliner yang berkesan.</p>

            </div>
            <div class="right">
                <img src="{{ asset('images/image-6.jpg') }}" alt="Tentang">
            </div>
        </div>
    </section>
@endsection