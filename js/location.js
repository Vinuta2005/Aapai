if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(sendPosition);
}

function sendPosition(position) {

    fetch("../php/location.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "lat=" + position.coords.latitude + "&lng=" + position.coords.longitude
    });

}