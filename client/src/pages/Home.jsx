import Navbar   from '../components/layout/Navbar'
import Footer   from '../components/layout/Footer'
import Hero     from '../components/sections/Hero'
import About    from '../components/sections/About'
import Experience from '../components/sections/Experience'
import Projects from '../components/sections/Projects'
import Skills   from '../components/sections/Skills'
import Contact  from '../components/sections/Contact'

// 1. Updated DIVIDER to dynamically transition from light gray to dark-tinted white
const DIVIDER = () => (
  <div className="h-[1px] mx-6 bg-gradient-to-r from-transparent via-slate-200 dark:via-white/10 to-transparent" />
)

export default function Home() {
  return (
    // 2. Swapped hardcoded background for CSS variables and added transition timings
    <div className="bg-[var(--bg-base)] text-[var(--text-primary)] min-h-screen transition-colors duration-300">
      <Navbar />
      <Hero />
      <DIVIDER />
      <About />
      <DIVIDER />
      <Experience />
      <DIVIDER />
      <Projects />
      <DIVIDER />
      <Skills />
      <DIVIDER />
      <Contact />
      <Footer />
    </div>
  )
}