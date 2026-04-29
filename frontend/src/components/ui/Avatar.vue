<template>
  <div
    :class="[
      'inline-flex items-center justify-center overflow-hidden rounded-full bg-surface-raised text-text-strong',
      sizeClasses[size]
    ]"
  >
    <span v-if="initials" class="font-medium" :class="textClasses[size]">
      {{ initials }}
    </span>
    <img v-else-if="src" :src="src" :alt="alt" class="h-full w-full object-cover" />
    <UserIcon v-else :class="iconClasses[size]" class="text-text-subtle" />
  </div>
</template>

<script setup>
import { UserIcon } from 'lucide-vue-next';

const props = defineProps({
  src: { type: String, default: null },
  alt: { type: String, default: 'Avatar' },
  initials: { type: String, default: null },
  size: {
    type: String,
    default: 'md',
    validator: (v) => ['sm', 'md', 'lg'].includes(v),
  },
});

const sizeClasses = {
  sm: 'h-6 w-6',
  md: 'h-8 w-8',
  lg: 'h-10 w-10',
};

const textClasses = {
  sm: 'text-[10px]',
  md: 'text-xs',
  lg: 'text-sm',
};

const iconClasses = {
  sm: 'h-3 w-3',
  md: 'h-4 w-4',
  lg: 'h-5 w-5',
};
</script>
