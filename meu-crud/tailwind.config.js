/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          DEFAULT: "#FF4DA6", // rosa vibrante (base principal)
          light: "#FF80BF",   // rosa claro
          dark: "#CC3D85",    // rosa escuro
        },
        secondary: {
          DEFAULT: "#C084FC", // roxo pastel
          light: "#E9D5FF",   // lilás suave
          dark: "#7E22CE",    // roxo profundo
        },
        accent: {
          DEFAULT: "#FFDEE9", // rosa bem clarinho (fundo)
          soft: "#FFD6E8",    // detalhe suave
          pop: "#FF99CC",     // destaque chamativo
        },
        neutral: {
          DEFAULT: "#FDF2F8", // quase branco com toque rosado
          light: "#FFFFFF",    // branco puro
          dark: "#4B5563",    // cinza escuro para textos
          darker: "#111827",   // fundo escuro opcional
        },
        success: {
          DEFAULT: "#10B981", // verde padrão
          light: "#D1FAE5",   // verde claro
          dark: "#064E3B",    // verde escuro
        },
        warning: {
          DEFAULT: "#F59E0B", // laranja padrão
          light: "#FEF3C7",   // laranja claro
          dark: "#78350F",    // laranja escuro
        },
        error: {
          DEFAULT: "#EF4444", // vermelho padrão
          light: "#FEE2E2",   // vermelho claro
          dark: "#991B1B",    // vermelho escuro
        },
      },
      borderRadius: {
        lg: "0.75rem",       // mais arredondado para cartões
      },
      boxShadow: {  
        sm: "0 1px 2px 0 rgba(0, 0, 0, 0.05)",
        DEFAULT: "0 1px 3px 0 rgba(0,0,0,0.1), 0 1px 2px 0 rgba(0,0,0,0.06)",
        md: "0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06)",
      },
      transitionProperty: {
        'colors': 'background-color, border-color, color, fill, stroke',
        'spacing': 'margin, padding',
      },
    },
  },
  plugins: [],
}
