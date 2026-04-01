function errorSwal(message) {
    Swal.fire({
        icon: 'error',
        title: 'Error !',
        text: message
    });
}

function successSwal(message) {
    Swal.fire({
        icon: 'success',
        title: 'Success !',
        text: message
    }).then((result) => {
        location.reload();
    });
}