function BindTel() {
    var inputTel = document.querySelector("#telField");
    if (inputTel) {
        window.intlTelInput(inputTel, {
            initialCountry: "auto",
            geoIpLookup: function(callback) {
                $.get('https://ipinfo.io', function() {}, "jsonp").always(function(resp) {
                    var countryCode = (resp && resp.country) ? resp.country : "";
                    /*if (countryCode != "") {
                        alert('here');
                        hdnCountryCode = document.getElementById("hdnCountryCode");
                        if (hdnCountryCode != null) {
                            hdnCountryCode.value = countryCode;
                            alert(hdnCountryCode.value);
                        }
                    }*/
                    callback(countryCode);

                    var countryData = window.intlTelInputGlobals.getCountryData(),
                        input = document.querySelector("#telField");
                    for (var i = 0; i < countryData.length; i++) {
                        var country = countryData[i];
                        if (countryCode.toLowerCase() == country.iso2) { // iso2 = PK

                            hdnCountryName = document.getElementById("hdnCountryName");
                            if (hdnCountryName != null) {
                                hdnCountryName.value = country.name; // name = Pakistan
                            }

                            hdnCountryCode = document.getElementById("hdnCountryCode");
                            if (hdnCountryCode != null) {
                                hdnCountryCode.value = country.dialCode; // dialCode = 92
                            }

                            break;
                        }
                    }
                });
            }


        });


    }
    $(document).ready(function() {
        var inputTel = document.querySelector("#telField");
        if (inputTel) {}
        $("ul[id*=country-listbox] li").click(function() {
            if ($(this).text().split('+').length > 0) {
                var countryName = $(this).text().split('+')[0]; // gets text contents of clicked li
                var countryCode = $(this).text().split('+')[1];
                hdnCountryName = document.getElementById("hdnCountryName");
                if (hdnCountryName != null) {
                    hdnCountryName.value = countryName;
                }

                hdnCountryCode = document.getElementById("hdnCountryCode");
                if (hdnCountryCode != null) {
                    hdnCountryCode.value = countryCode;
                }
            }
        });

    });

}