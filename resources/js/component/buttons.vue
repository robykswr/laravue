<template>
    <div>
       <button type="button" :class="classButton">{{  title  }}</button>
    </div>
</template>
<script setup>

defineProps({
    title: String,
    classButton: String
})
</script>