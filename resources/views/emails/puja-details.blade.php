@component('mail::message')
# Puja Details

Hello, {{ $name }}!

Here are the details for your Puja:
- **Puja Name:** {{ $puja }}
- **Date:** {{ $date }}
- **Time:** {{ $time }}
- **Astrologer:** {{ $astrologer }}
- **Meeting Link:** [Join Meeting]({{ $meetLink }})

Thank you for choosing our service.

Thanks,  
{{ config('app.name') }}
@endcomponent
