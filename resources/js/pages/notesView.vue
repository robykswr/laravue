<template>
    <div>
        <div class="container">
            
            <div class="p-3 mt-5">
                <Table></Table>
            </div>    
        </div>
    </div>
</template>
<script setup>
import Table from '../component/table.vue';
import Buttons from '../component/buttons.vue';
import { ref } from 'vue';
import axios from 'axios';

const title = ref('');
const content = ref('');




</script>