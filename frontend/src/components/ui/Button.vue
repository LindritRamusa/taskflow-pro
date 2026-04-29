<template>
  <button
    :class="[
      'inline-flex items-center justify-center rounded transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background',
      sizeClasses[size],
      variantClasses[variant],
      { 'opacity-50 cursor-not-allowed': disabled }
    ]"
    :disabled="disabled"
    @click="$emit('click', $event)"
  >
    <slot name="icon-left"></slot>
    <span :class="{'ml-2': $slots['icon-left'], 'mr-2': $slots['icon-right']}">
      <slot></slot>
    </span>
    <slot name="icon-right"></slot>
  </button>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  variant: {
    type: String,
    default: 'primary',
    validator: (v) => ['primary', 'secondary', 'subtle', 'danger', 'warning'].includes(v),
  },
  size: {
    type: String,
    default: 'md',
    validator: (v) => ['sm', 'md', 'lg', 'icon'].includes(v),
  },
  disabled: {
    type: Boolean,
    default: false,
  },
});

defineEmits(['click']);

const sizeClasses = {
  sm: 'px-2 py-1 text-xs font-medium',
  md: 'px-3 py-1.5 text-sm font-medium',
  lg: 'px-4 py-2 text-base font-medium',
  icon: 'p-1.5',
};

const variantClasses = {
  primary: 'bg-primary text-[#1D2125] hover:bg-primary-hover active:bg-primary-active font-semibold',
  secondary: 'bg-surface-raised text-text-strong hover:bg-surface-overlay active:bg-surface-overlay',
  subtle: 'bg-transparent text-text hover:bg-surface-raised active:bg-surface-overlay',
  danger: 'bg-danger text-white hover:bg-danger-hover',
  warning: 'bg-warning text-slate-900 hover:bg-warning-hover',
};
</script>
