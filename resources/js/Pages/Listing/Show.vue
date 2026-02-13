<template>
 <div class="flex flex-col-reverse md:grid md:grid-cols-12 gap-4">
    <Box v-if="listing.images.length" class="md:col-span-7 flex items-center">
        <div  class="grid grid-cols-2 gap-1">
        <img
          v-for="image in listing.images" :key="image.id"
          :src="image.src"
        />
      </div>
    </Box>

    <EmptyState class="md:col-span-7 flex items-center" v-else>No Images</EmptyState>

    <div class="md:col-span-5 flex flex-col gap-4">
      <Box>
        <template #header>
          Basic info
        </template>
        <Price :price="listing.price" class="text-2xl font-bold" />
        <ListingSpace :listing="listing" class="text-lg" />
        <ListingAddress :listing="listing" class="text-gray-500" />
      </Box>

      <Box>
    <template #header>
      Monthly Payment
    </template>

    <div>
      <label class="label">Interest rate ({{ interestRate }}%)</label>
      <input
        class="w-full h-4 bg-gray-200 rounded-lg appearance-none cursor-pointer dark:bg-gray-700"
        v-model.number="interestRate"
        type="range"
        min="0.1"
        max="30"
        step="0.1"
      />

      <label class="label">Loan duration ({{ duration }} years)</label>
      <input
        class="w-full h-4 bg-gray-200 rounded-lg appearance-none cursor-pointer dark:bg-gray-700"
        v-model.number="duration"
        type="range"
        min="3"
        max="35"
        step="1"
      />

      <div class="text-gray-600 dark:text-gray-300 mt-2">
        <div class="text-gray-400">Your Monthly Payment</div>
        <Price :price="monthlyPayment" class="text-3xl" />
      </div>

      <div class="mt-2 text-gray-500">
        <div  class="flex justify-between">
            <div>Total Paid</div>
            <Price :price="totalPaid" class="font-medium"></Price>
        </div>
      </div>

      <div class="mt-2 text-gray-500">
        <div  class="flex justify-between">
            <div>Principal Paid</div>
            <Price :price="listing.price" class="font-medium"></Price>
        </div>
      </div>


      <div class="mt-2 text-gray-500">
        <div  class="flex justify-between">
            <div>Total Interest</div>
            <Price :price="totalInterest" class="font-medium"></Price>
        </div>
      </div>

    </div>
  </Box>

  <MakeOffer v-if="user && !offerMade" @offerUpdated="price = $event" :listingId="listing.id" :price="listing.price" />
  <OfferMade v-if="user && offerMade" :offer="offerMade"/>
    </div>
  </div>
</template>
    <script setup>
    //since we are passing data we define props
    import { Link, usePage } from '@inertiajs/vue3';
import ListingAddress from '../../components/ListingAddress.vue';
import ListingSpace from '../../components/UI/ListingSpace.vue';
import Price from '../../components/UI/Price.vue';
import Box from '../../components/UI/Box.vue';

// import { ref, computed } from 'vue'
import { computed, ref} from 'vue'

// Example values
const interestRate = ref(2.5) // percentage
const duration = ref(25) // years

import { useMonthlyPayment } from '../../composables/useMonthlyPayment';
import MakeOffer from './Show/Components/MakeOffer.vue';
import OfferMade from './Show/Components/OfferMade.vue';
import EmptyState from '../../components/UI/EmptyState.vue';

const props=  defineProps(
        {
            listing:Array,
            offerMade:Object
        }
    )
const price = ref(props.listing.price)
const { monthlyPayment , totalPaid, totalInterest } =useMonthlyPayment(price, interestRate, duration)


const offer = ref(props.listing.price)


const page = usePage()
const flashSuccess = computed(
() => page.props.flash.success,
)

const user = computed(
    () => page.props.user)


    </script>

