<template>
    <footer>
        <div class="bg-fuchsia-950">
            <nav class="flex flex-col gap-4 items-center md:flex-row p-5  justify-between">
                <ul class="flex flex-col flex-1 justify-center">
                    <li><img :src="flee" alt="" class="h-10"></li>
                </ul>
                <ul class="grid items-center text-center">
                    <li class="text-white text-base p-1">fleescaperoom@flee.com</li>
                    <li class="text-white text-base p-1">904 349 304</li>
                    <li class="text-white text-base p-1">Ornilla Doctor Kalea 2, Otxarkoaga - Txurdinaga, 48004 Bilbo, Bizkaia</li>
                </ul>
                <ul class="flex flex-1 justify-items-end justify-end items-center">
                    <li><a href="#" class="inline-block "><img :src="instagram" alt="instagram" class="w-12 p-2 hover:animate-heartbeat"></a></li>
                    <li><a href="#" class="inline-block "><img :src="twitter" alt="twitter" class="w-12 p-2 hover:animate-heartbeat" ></a></li>
                    <li><a href="#" class="inline-block "><img :src="youtube" alt="youtube" class="w-12 p-2 hover:animate-heartbeat"></a></li>
                </ul>
            </nav>
        </div>
    </footer>  
</template>
<script setup>
const flee = "/media/Flee_logo.png"
const instagram = "/media/home/instagram.svg"
const twitter = "/media/home/twitter.svg"
const youtube = "/media/home/youtube.svg"
</script>

