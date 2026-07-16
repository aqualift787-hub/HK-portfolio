import { useEffect, useState } from 'react'
import { Routes, Route, NavLink, useNavigate } from 'react-router-dom'
import { LayoutDashboard, Briefcase, FolderOpen, Star, Inbox, LogOut, User } from 'lucide-react'
import { useAuth } from '../../context/AuthContext'
import AdminProjects   from './Projects'
import AdminExperience from './Experience'
import AdminAbout      from './About'
import AdminLeads      from './Leads'
import toast from 'react-hot-toast'
import { usePortfolioStore } from '../../store/portfolioStore'
import api from '../../services/api'

const NAV = [
  { to: '',             Icon: LayoutDashboard, label: 'Overview'   },
  { to: 'about',        Icon: User,            label: 'About'      },
  { to: 'projects',     Icon: FolderOpen,      label: 'Projects'   },
  { to: 'experience',   Icon: Briefcase,       label: 'Experience' },
  { to: 'leads',        Icon: Inbox,           label: 'Leads'      },
]

function Sidebar() {
  const { logout, user } = useAuth()
  const navigate = useNavigate()

  const handleLogout = async () => {
    await logout()
    toast.success('Logged out')
    navigate('/login')
  }

  const base = 'flex items-center gap-2.5 px-3 py-2 rounded-[8px] text-sm font-medium transition-all duration-150'
  const active = `${base} bg-[rgba(99,102,241,.15)] text-white border border-[rgba(99,102,241,.25)]`
  const idle   = `${base} text-[#64748B] hover:text-white hover:bg-[rgba(255,255,255,.05)]`

  return (
    <aside className="w-56 flex-shrink-0 flex flex-col h-screen sticky top-0"
      style={{ background:'#0A0D16', borderRight:'1px solid rgba(255,255,255,.06)' }}>
      {/* Logo */}
      <div className="px-5 py-5 border-b border-white/[0.06]">
        <div className="font-display font-bold text-lg grad-text">HAK Admin</div>
        <div className="text-[10px] text-[#334155] mt-0.5 font-mono">{user?.email || 'admin'}</div>
      </div>

      {/* Nav */}
      <nav className="flex-1 p-3 flex flex-col gap-1">
        {NAV.map(({ to, Icon, label }) => (
          <NavLink key={label} to={`/admin${to ? '/' + to : ''}`} end={!to}
            className={({ isActive }) => isActive ? active : idle}>
            <Icon size={15} />
            {label}
          </NavLink>
        ))}
      </nav>

      {/* Logout */}
      <div className="p-3 border-t border-white/[0.06]">
        <button onClick={handleLogout} className={`${idle} w-full`}>
          <LogOut size={15} />
          Logout
        </button>
        <a href={import.meta.env.BASE_URL || '/'} target="_blank" rel="noopener noreferrer"
          className={`${idle} w-full mt-1 text-[#6366F1] hover:text-[#818CF8]`}>
          <Star size={15} />
          View Portfolio
        </a>
      </div>
    </aside>
  )
}

function Overview() {
  const { projects, experiences, leads, skills, fetchProjects, fetchExperiences, fetchLeads, fetchSkills } = usePortfolioStore()
  const { user } = useAuth()
  const [saving, setSaving] = useState(false)
  const [form, setForm] = useState({ currentPassword:'', username:'', newPassword:'', confirmPassword:'' })

  useEffect(() => {
    fetchProjects({ status: undefined })
    fetchExperiences()
    fetchLeads()
    fetchSkills()
  }, [fetchProjects, fetchExperiences, fetchLeads, fetchSkills])

  const cards = [
    { label:'Projects',   color:'#6366F1', icon:'📁', value: projects.length },
    { label:'Experience', color:'#22D3EE', icon:'💼', value: experiences.length },
    { label:'Leads',      color:'#22C55E', icon:'📬', value: leads.length },
    { label:'Skills',     color:'#C084FC', icon:'⚡', value: skills.length },
  ]

  const handleChange = (e) => {
    setForm(prev => ({ ...prev, [e.target.name]: e.target.value }))
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    if (!form.currentPassword) {
      toast.error('Current password is required')
      return
    }
    if ((form.newPassword || form.confirmPassword) && form.newPassword !== form.confirmPassword) {
      toast.error('New passwords do not match')
      return
    }

    setSaving(true)
    try {
      const payload = { currentPassword: form.currentPassword }
      if (form.username.trim()) payload.username = form.username.trim()
      if (form.newPassword) payload.newPassword = form.newPassword
      if (form.confirmPassword) payload.confirmPassword = form.confirmPassword
      const { data } = await api.post('/auth.php?action=update-credentials', payload)
      toast.success(data.message || 'Credentials updated successfully')
      setForm({ currentPassword:'', username:'', newPassword:'', confirmPassword:'' })
    } catch (err) {
      toast.error(err.response?.data?.message || 'Failed to update credentials')
    } finally {
      setSaving(false)
    }
  }

  return (
    <div className="p-8">
      <h1 className="font-display font-bold text-2xl mb-2">Dashboard Overview</h1>
      <p className="text-[#64748B] text-sm mb-8">Manage all portfolio content from here.</p>
      <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
        {cards.map(c => (
          <div key={c.label} className="glass p-5 flex flex-col gap-3">
            <span className="text-2xl">{c.icon}</span>
            <div className="font-display font-bold text-lg" style={{ color:c.color }}>{c.value}</div>
            <div className="text-[11px] text-[#64748B] uppercase tracking-wider font-medium">{c.label}</div>
          </div>
        ))}
      </div>

      <div className="mt-8 glass p-6 max-w-2xl">
        <div className="flex items-center justify-between mb-4">
          <div>
            <h2 className="font-display font-semibold text-lg">Update Admin Credentials</h2>
            <p className="text-sm text-[#64748B] mt-1">Current account: {user?.email || 'admin'}</p>
          </div>
        </div>
        <form onSubmit={handleSubmit} className="grid gap-4">
          <div>
            <label className="block text-[11px] text-[#64748B] mb-1">Current Password</label>
            <input name="currentPassword" type="password" value={form.currentPassword} onChange={handleChange} className="w-full bg-white/[0.04] border border-white/[0.08] rounded-[8px] px-3 py-2 text-sm text-white outline-none" required />
          </div>
          <div>
            <label className="block text-[11px] text-[#64748B] mb-1">New Username</label>
            <input name="username" type="text" value={form.username} onChange={handleChange} className="w-full bg-white/[0.04] border border-white/[0.08] rounded-[8px] px-3 py-2 text-sm text-white outline-none" placeholder="Enter new username" />
          </div>
          <div className="grid md:grid-cols-2 gap-4">
            <div>
              <label className="block text-[11px] text-[#64748B] mb-1">New Password</label>
              <input name="newPassword" type="password" value={form.newPassword} onChange={handleChange} className="w-full bg-white/[0.04] border border-white/[0.08] rounded-[8px] px-3 py-2 text-sm text-white outline-none" placeholder="Leave blank to keep current" />
            </div>
            <div>
              <label className="block text-[11px] text-[#64748B] mb-1">Confirm Password</label>
              <input name="confirmPassword" type="password" value={form.confirmPassword} onChange={handleChange} className="w-full bg-white/[0.04] border border-white/[0.08] rounded-[8px] px-3 py-2 text-sm text-white outline-none" placeholder="Confirm new password" />
            </div>
          </div>
          <button type="submit" disabled={saving} className="w-full md:w-auto px-4 py-2 rounded-[8px] text-sm font-semibold text-white disabled:opacity-60" style={{ background:'linear-gradient(135deg,#6366F1,#818CF8)' }}>
            {saving ? 'Saving…' : 'Save Credentials'}
          </button>
        </form>
      </div>
    </div>
  )
}

export default function AdminDashboard() {
  return (
    <div className="flex min-h-screen" style={{ background:'#07090F' }}>
      <Sidebar />
      <main className="flex-1 overflow-auto">
        <Routes>
          <Route index          element={<Overview />} />
          <Route path="about"      element={<AdminAbout />} />
          <Route path="projects"   element={<AdminProjects />} />
          <Route path="experience" element={<AdminExperience />} />
          <Route path="leads"      element={<AdminLeads />} />
        </Routes>
      </main>
    </div>
  )
}
