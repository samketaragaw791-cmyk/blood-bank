<html>
<head>
       
</head>
<body bgcolor=white>
    <script>
            function check() {
                if (document.rpo.uid.value == "") {
                    document.getElementById("ide").innerHTML = "please inter user id";
                    document.rpo.uid.focus();
                    return false;
                }

                return true;
            }
        </script>
		<script language="JavaScript">
                            if (document.all || document.getElementById)
                                document.write('<span id="worldclock" style="font:bold 25px Arial;"></span><br>')
                            zone = 0;
                            isitlocal = true;
                            ampm = '';
                            function updateclock(z) {
                                zone = z.options[z.selectedIndex].value;
                                isitlocal = (z.options[0].selected) ? true : false;
                            }
                            function WorldClock() {
                                now = new Date();
                                ofst = now.getTimezoneOffset() / 60;
                                secs = now.getSeconds();
                                sec = -1.57 + Math.PI * secs / 30;
                                mins = now.getMinutes();
                                min = -1.57 + Math.PI * mins / 30;
                                hr = (isitlocal) ? now.getHours() : (now.getHours() + parseInt(ofst)) + parseInt(zone);
                                hrs = -1.575 + Math.PI * hr / 6 + Math.PI * parseInt(now.getMinutes()) / 360;
                                if (hr < 0)
                                    hr += 24;
                                if (hr > 23)
                                    hr -= 24;
                                ampm = (hr > 11) ? "ምሽት" : "ቀን";
                                statusampm = ampm.toLowerCase();

                                hr2 = hr;
                                if (hr2 == 0)
                                    hr2 = 12;
                                (hr2 < 13) ? hr2 : hr2 %= 12;
                                if (hr2 < 10)
                                    hr2 = "0" + hr2

                                var finaltime = hr2 + ':' + ((mins < 10) ? "0" + mins : mins) + ':' + ((secs < 10) ? "0" + secs : secs) + ' ' + statusampm;
                                if (document.all)
                                    worldclock.innerHTML = finaltime
                                else if (document.getElementById)
                                    document.getElementById("worldclock").innerHTML = finaltime
                                else if (document.layers) {
                                    document.worldclockns.document.worldclockns2.document.write(finaltime)
                                    document.worldclockns.document.worldclockns2.document.close()
                                }


                                setTimeout('WorldClock()', 1000);
                            }

                            window.onload = WorldClock
                        </script>

                        <form name="where" bgcolor="white" color="pink"> 
                            <select name="city" size="1" onchange="updateclock(this);"> 
                                <option value="" selected>Local time</option>
                                <option value="0">London GMT</option> 
                                <option value="1">Rome</option>
                                <option value="7">Bangkok</option>
                                <option value="8">Hong Kong</option>
                                <option value="9">Tokyo</option> 
                                <option value="10">Sydney</option>
                                <option value="-8">San Francisco</option> 
                                <option value="-5">New York</option>
                            </select>
                        </form>
                        <div class="well-sm" id="balem">
                            <table><tr><td>
                                        <script language="JavaScript" type="text/javascript">
                                            // This array holds the "friendly" day names
                                            var day_names = new Array(7)
                                            day_names[0] = "Sunday"
                                            day_names[1] = "Monday"
                                            day_names[2] = "Tuesday"
                                            day_names[3] = "Wednesday"
                                            day_names[4] = "Thursday"
                                            day_names[5] = "Friday"
                                            day_names[6] = "Saturday"
                                            // This array holds the "friendly" month names
                                            var month_names = new Array(12)
                                            month_names[0] = "January"
                                            month_names[1] = "February"
                                            month_names[2] = "March"
                                            month_names[3] = "April"
                                            month_names[4] = "May"
                                            month_names[5] = "June"
                                            month_names[6] = "July"
                                            month_names[7] = "August"
                                            month_names[8] = "September"
                                            month_names[9] = "October"
                                            month_names[10] = "November"
                                            month_names[11] = "December"
                                            // Get the current date
                                            date_now = new Date()
                                            // Figure out the friendly day name
                                            day_value = date_now.getDay()
                                            date_text = day_names[day_value]
                                            // Figure out the friendly month name
                                            month_value = date_now.getMonth()
                                            date_text += " " + month_names[month_value]
                                            // Add the day of the month
                                            date_text += " " + date_now.getDate()
                                            // Add the year
                                            date_text += ", " + date_now.getFullYear()
                                            // Get the minutes in the hour
                                            minute_value = date_now.getMinutes()
                                            if (minute_value < 10) {
                                                minute_value = "0" + minute_value
                                            }
                                            // Get the hour value and use it to customize the greeting
                                            hour_value = date_now.getHours()
                                            if (hour_value == 0) {
                                                greeting = "Good morning, "
                                                time_text = " at " + (hour_value + 12) + ":" + minute_value + " ቀን"
                                            } else if (hour_value < 12) {
                                                greeting = "Good morning!"
                                                time_text = " at " + hour_value + ":" + minute_value + " ቀን"
                                            } else if (hour_value == 12) {
                                                greeting = "Good afternoon!"
                                     

                           </script>
                      </td></tr></table>
                        <br>
          <div>
	  
					</script>
					
</body>
</html>