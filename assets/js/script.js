$(document).ready(function() {
    // hilangkan tombol cari
    $('#tombol-cari').hide();

    // event ketika keyword ditulis
    $('#keyword').on('keyup', function() {
        // munculkan loading
        $('.loading').show();
        
        // // ajax request menggunakan load
        // $('#container').load('ajax/mahasiswa.php?keyword=' + $('#keyword').val(), function() {
        //     // sembunyikan loading setelah selesai
        //     $('.loading').hide();
        // });


        // ajax request menggunakan $.getJSON
        $.get('ajax/mahasiswa.php', {keyword: $('#keyword').val()}, function(data) {

            $('#container').html(data);
            $('.loading').hide();

        });


    });
    
});