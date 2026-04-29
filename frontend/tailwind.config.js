export default {
  content: ['./index.html', './src/**/*.{vue,js}'],
  theme: {
    extend: {
      colors: {
        background: '#1D2125',
        surface: '#22272B',
        'surface-raised': '#2C333A',
        'surface-overlay': '#38414A',
        primary: {
          DEFAULT: '#579DFF',
          hover: '#85B8FF',
          active: '#CCE0FF',
        },
        danger: {
          DEFAULT: '#F15B50',
          hover: '#F87168',
        },
        success: {
          DEFAULT: '#22A06B',
          hover: '#21B66E',
        },
        warning: {
          DEFAULT: '#E2B203',
          hover: '#F5CD47',
        },
        text: {
          DEFAULT: '#B6C2CF',
          subtle: '#8C9BAB',
          strong: '#DCDFE4',
        },
        border: {
          DEFAULT: '#38414A',
        }
      },
      boxShadow: {
        'jira-sm': '0 1px 1px rgba(9, 30, 66, 0.25), 0 0 1px 1px rgba(9, 30, 66, 0.13)',
        'jira-overlay': '0 8px 12px rgba(9, 30, 66, 0.15), 0 0 1px rgba(9, 30, 66, 0.31)',
      }
    },
  },
  plugins: [],
};
