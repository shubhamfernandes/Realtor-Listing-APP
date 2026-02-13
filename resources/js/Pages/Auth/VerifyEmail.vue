<template>
You need to verify first

<div>
<Link :href="route('verification.send')" method="POST" as="button" class="text-indigo-600 dark:text-indigo-400" >Resend verification Email</Link>
</div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

</script>
