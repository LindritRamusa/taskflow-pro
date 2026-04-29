<template>
  <span
    :class="[
      'inline-flex items-center rounded-sm px-1.5 py-0.5 text-xs font-bold uppercase tracking-wider',
      variantClasses[variant]
    ]"
  >
    <slot></slot>
  </span>
</template>

<script setup>
const props = defineProps({
  variant: {
    type: String,
    default: 'default',
    validator: (v) => ['default', 'primary', 'success', 'warning', 'danger', 'inprogress'].includes(v),
  },
});

const variantClasses = {
  default: 'bg-surface-raised text-text-subtle',
  primary: 'bg-primary text-[#1D2125]',
  success: 'bg-[#144B2E] text-[#4BCE97]',
  warning: 'bg-[#533F04] text-[#E2B203]',
  danger: 'bg-[#5D1F1A] text-[#F15B50]',
  inprogress: 'bg-[#09326C] text-[#579DFF]',
};
</script>
