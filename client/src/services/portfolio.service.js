import api from './api'

/**
 * All PHP endpoints follow pattern:
 * GET    /about.php
 * PUT    /about.php
 * GET    /projects.php
 * GET    /projects.php?slug=xxx
 * POST   /projects.php
 * PUT    /projects.php?id=xxx
 * DELETE /projects.php?id=xxx
 * etc.
 */
export const portfolioService = {

  /* ── About ──────────────────────────────────────────── */
  getAbout:    ()       => api.get('/about.php').then(r => r.data.data),
  updateAbout: (data)   => api.put('/about.php', data).then(r => r.data.data),

  /* ── Projects ───────────────────────────────────────── */
  getProjects:     (params = {}) => api.get('/projects.php', { params }).then(r => r.data.data),
  getProjectBySlug:(slug)        => api.get('/projects.php', { params: { slug } }).then(r => r.data.data),
  createProject:   (data)        => api.post('/projects.php', data).then(r => r.data.data),
  updateProject:   (id, data)    => api.put('/projects.php', data, { params: { id } }).then(r => r.data.data),
  deleteProject:   (id)          => api.delete('/projects.php', { params: { id } }).then(r => r.data),

  /* ── Experience ─────────────────────────────────────── */
  getExperiences:   ()           => api.get('/experiences.php').then(r => r.data.data),
  createExperience: (data)       => api.post('/experiences.php', data).then(r => r.data.data),
  updateExperience: (id, data)   => api.put('/experiences.php', data, { params: { id } }).then(r => r.data.data),
  deleteExperience: (id)         => api.delete('/experiences.php', { params: { id } }).then(r => r.data),

  /* ── Skills ─────────────────────────────────────────── */
  getSkills:    ()       => api.get('/skills.php').then(r => r.data.data),
  updateSkills: (skills) => api.put('/skills.php', { skills }).then(r => r.data.data),

  /* ── Leads ──────────────────────────────────────────── */
  submitLead:   (data)        => api.post('/leads.php', data).then(r => r.data),
  getLeads:     (params = {}) => api.get('/leads.php', { params }).then(r => {
    const payload = r.data?.data ?? []
    if (Array.isArray(payload)) return payload
    return payload.leads ?? []
  }),
  updateLead:   (id, data)    => api.put('/leads.php', data, { params: { id } }).then(r => r.data.data),
  deleteLead:   (id)          => api.delete('/leads.php', { params: { id } }).then(r => r.data),

  /* ── Upload ─────────────────────────────────────────── */
  uploadMedia: (file) => {
    const form = new FormData()
    form.append('file', file)
    return api.post('/upload.php', form, {
      headers: { 'Content-Type': 'multipart/form-data' },
    }).then(r => r.data.data)
  },
}
