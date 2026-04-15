<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo of ajax</title>
    <meta name="csrf-token" content="{{csrf_token()}}">
</head>
<body>
    
<h2>this is example of laravel</h2> 

<button onclick="loadmessage()">click to load message</button>
<p id="result"></p>

<script>
   function loadmessage(){
    let xhr = new XMLHttpRequest();
  xhr.open("get" , "{{route('get.message')}}",true);
  xhr.onload = function(){
    if(this.status===200){
        let data=JSON.parse(this.responseText);
        document.getElementById("result").innerText=data.message;
    }
  };
  xhr.send();

   }

</script>

</body>
</html>