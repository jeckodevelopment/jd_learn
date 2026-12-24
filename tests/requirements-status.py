#!/usr/bin/env python3
"""Regression checks for claims that must never be inferred from green CI."""
import copy,importlib.util,json,unittest,contextlib,io
from pathlib import Path
ROOT=Path(__file__).resolve().parents[1]
spec=importlib.util.spec_from_file_location('status',ROOT/'tools/check_status.py')
status=importlib.util.module_from_spec(spec);spec.loader.exec_module(status)
class Reconciliation(unittest.TestCase):
 def setUp(self):
  self.rows=status.read_csv('docs/REQUIREMENTS_STATUS.csv')
  self.evidence=json.loads((ROOT/'docs/IMPLEMENTATION_EVIDENCE.json').read_text())
 def check(self):status.check_reconciliation(self.rows,self.evidence)
 def test_implemented_does_not_require_human_acceptance(self):self.check()
 def test_reported_07418_manual_scenarios_are_linked_without_full_acceptance(self):
  register=json.loads((ROOT/'docs/MANUAL_QA_EVIDENCE.json').read_text())
  cases={case['id']:case for case in register['cases']}
  self.assertEqual(len(cases),len(register['cases']))
  rows={row['Requisito']:row for row in self.rows}
  recorded={key:case for key,case in cases.items() if key.startswith('QA-07418-')}
  self.assertIn('QA-07418-CERT-ISSUE',recorded)
  for key,case in recorded.items():
   with self.subTest(case=key):
    self.assertEqual(case['scope'],'partial')
    self.assertIsInstance(case['build'],dict)
    self.assertIn(case['result'],{'passed','failed','blocked'})
    for req in case['requirement_ids']:
     row=rows[req]
     self.assertIn(key,row['Evidenza accettazione Joomla'])
     self.assertIn(row['Accettazione Joomla'], {'Parziale', 'Superata'})
    if row['Accettazione Joomla']=='Superata':
     self.assertIn(req,self.evidence['full_requirement_acceptance'])
  self.assertEqual(recorded['QA-07418-CERT-OPTION']['result'],'failed')
  self.assertEqual(recorded['QA-07418-REJECT-RETRY']['result'],'failed')
  self.assertEqual(recorded['QA-07418-TEACHER-ACL']['result'],'blocked')
  self.assertFalse(any(key.startswith('QA-07418-QUIZ') for key in recorded))
 def test_core04_05_06_software_closure_separate_from_manual_acceptance(self):
  inventory=json.loads((ROOT/'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']
  for requirement, expected in [('CORE-04',3),('CORE-05',2),('CORE-06',2)]:
   with self.subTest(requirement=requirement):
    units=inventory[requirement]
    row=next(r for r in self.rows if r['Requisito']==requirement)
    self.assertEqual(len(units),expected)
    self.assertTrue(all(unit['status']=='implemented' and unit['evidence'] for unit in units))
    self.assertEqual(row['Stato implementazione'],'Completata')
    self.assertTrue(row['Residui implementativi 1.0.0'].startswith('Nessuno'))
    expected_manual={'CORE-04':'Superata','CORE-05':'Superata','CORE-06':'Superata'}
    self.assertEqual(row['Accettazione Joomla'],expected_manual[requirement])
    if requirement=='CORE-04':
     cases=json.loads((ROOT/'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases']
     case=next(c for c in cases if c['id']=='QA-07469-AFTERNOON-COURSE-BULK-ACL-ROLLBACK')
     self.assertIn(requirement,case['requirement_ids'])
     self.assertEqual((case['scope'],case['result']),('partial','passed'))
     acceptance=self.evidence['full_requirement_acceptance'][requirement]
     self.assertEqual(acceptance['criteria'],['edit_acl','record_acl','teacher_edit'])
     self.assertEqual(acceptance['evidence_case'],'QA-07469-BQN-CORE04-ACL-FULL')
     self.assertIn(acceptance['evidence_case'],row['Evidenza accettazione Joomla'])
     full=next(c for c in cases if c['id']==acceptance['evidence_case'])
     self.assertEqual((full['requirement_ids'],full['result'],full['scope']),(['CORE-04'],'passed','full'))
     self.assertEqual(full['build'],acceptance['build'])
     self.assertTrue((ROOT/acceptance['report']).is_file())
    if requirement=='CORE-05':
     self.assertTrue(any(c['result']=='passed' and c['scope']=='partial' and requirement in c['requirement_ids'] for c in json.loads((ROOT/'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases']))
     acceptance=self.evidence['full_requirement_acceptance'][requirement]
     self.assertEqual(acceptance['criteria'],['overrides','layout_coverage'])
     self.assertEqual(acceptance['evidence_case'],'QA-CORE-07467-TEMPLATE-OVERRIDE-REINSTALL-FULL')
     self.assertIn(acceptance['evidence_case'],row['Evidenza accettazione Joomla'])
     case=next(c for c in json.loads((ROOT/'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases'] if c['id']==acceptance['evidence_case'])
     self.assertEqual((case['requirement_ids'],case['result'],case['scope']),(['CORE-05'],'passed','full'))
     self.assertEqual(case['build'],acceptance['build'])
     self.assertTrue((ROOT/acceptance['report']).is_file())
    if requirement=='CORE-06':
     case=next(c for c in json.loads((ROOT/'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases'] if c['id']=='QA-CORE-07438-BILINGUAL-JOOMLA-OVERRIDES')
     self.assertEqual((case['requirement_ids'],case['result'],case['scope']),(['CORE-06'],'passed','partial'))
     acceptance=self.evidence['full_requirement_acceptance'][requirement]
     self.assertEqual(acceptance['criteria'],[unit['id'] for unit in units])
     self.assertEqual(acceptance['evidence_case'],'QA-20261220-CORE06-LOCALIZATION-FULL')
     self.assertIn(acceptance['evidence_case'],row['Evidenza accettazione Joomla'])
     full=next(c for c in json.loads((ROOT/'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases'] if c['id']==acceptance['evidence_case'])
     self.assertEqual((full['requirement_ids'],full['result'],full['scope']),(['CORE-06'],'passed','full'))
     self.assertEqual(full['build'],acceptance['build'])
     self.assertTrue((ROOT/acceptance['report']).is_file())
    self.assertEqual(row['Criteri completi superati'],'Sì')
  self.check()
 def test_les01_stu04_core_implementation_preserves_manual_results(self):
  inventory=json.loads((ROOT/'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']
  for requirement,expected,manual in [('LES-01',4,'Superata'),('STU-04',3,'Superata')]:
   with self.subTest(requirement=requirement):
    criteria=inventory[requirement]
    row=next(r for r in self.rows if r['Requisito']==requirement)
    self.assertEqual(len(criteria),expected)
    self.assertTrue(all(unit['status']=='implemented' and unit['evidence'] for unit in criteria))
    self.assertEqual(row['Stato implementazione'],'Completata')
    self.assertTrue(row['Residui implementativi 1.0.0'].startswith('Nessuno'))
    self.assertEqual(row['Accettazione Joomla'],manual)
    self.assertEqual(row['Criteri completi superati'],'Sì')
    if requirement=='STU-04':
     self.assertIn('QA-STU-07418-SEQUENCE-FULL',row['Evidenza accettazione Joomla'])
    else:
     expected_cases = {'QA-MAT-07438-REQUIRED-DOCUMENT-EXPLICIT-CREDIT': 'passed',
                       'QA-LES-07438-AUDIO-CLASSROOM-500': 'failed'}
     register = json.loads((ROOT / 'docs/MANUAL_QA_EVIDENCE.json').read_text())
     by_id = {item['id']: item for item in register['cases']}
     acceptance = self.evidence['full_requirement_acceptance'][requirement]
     self.assertEqual(acceptance['criteria'], [unit['id'] for unit in criteria])
     full_case = by_id[acceptance['evidence_case']]
     self.assertIn(full_case['id'], row['Evidenza accettazione Joomla'])
     self.assertEqual(full_case['scope'], 'full')
     self.assertEqual(full_case['result'], 'passed')
     self.assertEqual(full_case['requirement_ids'], [requirement])
     self.assertEqual(full_case['build'], acceptance['build'])
     for case_id, result in expected_cases.items():
      self.assertIn(case_id, row['Evidenza accettazione Joomla'])
      self.assertEqual(by_id[case_id]['scope'], 'partial')
      self.assertEqual(by_id[case_id]['result'], result)
      self.assertIn(requirement, by_id[case_id]['requirement_ids'])
  self.check()
 def test_isc01_02_04_05_08_software_closure_preserves_manual_results(self):
  inventory = json.loads((ROOT / 'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']
  for requirement, expected, manual in [('ISC-01', 4, 'Superata'), ('ISC-02', 3, 'Superata'),
                                        ('ISC-04', 4, 'Superata'), ('ISC-05', 3, 'Superata'),
                                        ('ISC-08', 3, 'Superata')]:
   with self.subTest(requirement=requirement):
    criteria = inventory[requirement]
    row = next(r for r in self.rows if r['Requisito'] == requirement)
    self.assertEqual(len(criteria), expected)
    self.assertTrue(all(unit['status'] == 'implemented' and unit['evidence'] for unit in criteria))
    self.assertEqual(row['Stato implementazione'], 'Completata')
    self.assertTrue(row['Residui implementativi 1.0.0'].startswith('Nessuno'))
    self.assertEqual(row['Accettazione Joomla'], manual)
    self.assertEqual(row['Criteri completi superati'], 'Sì' if manual == 'Superata' else 'No')
    if requirement == 'ISC-02':
     acceptance = self.evidence['full_requirement_acceptance'][requirement]
     self.assertEqual(acceptance['criteria'], ['states', 'completion_separate'])
     self.assertEqual(acceptance['evidence_case'], 'QA-ENROL-07418-ISC02-FULL')
     self.assertIn('annullamento', row['Verifiche residue 1.0.0'])
    if requirement == 'ISC-04':
     acceptance = self.evidence['full_requirement_acceptance'][requirement]
     self.assertEqual(acceptance['evidence_case'], 'QA-ISC-07467-PM-BILINGUAL-PRECEDENCE-FULL')
     self.assertCountEqual(acceptance['criteria'], [unit['id'] for unit in criteria])
     records = json.loads((ROOT / 'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases']
     case = next(item for item in records if item['id'] == acceptance['evidence_case'])
     self.assertEqual((case['result'], case['scope'], case['requirement_ids']), ('passed', 'full', [requirement]))
  self.check()
 def test_07452_editorial_material_and_admission_acceptances_require_full_manual_evidence(self):
  inventory = json.loads((ROOT / 'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']
  register = json.loads((ROOT / 'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases']
  scenarios = {
   'ISC-01': 'QA-ISC-07452-SINGLE-ADMISSION-AND-SHARED-CAPACITY',
   'CORE-07': 'QA-CORE-07452-MULTILINGUAL-AND-DELEGATED-SELECTOR',
   'MAT-07': 'QA-MAT-07452-MANDATORY-DOCUMENT-AND-NO-DOWNLOAD-LEDGER',
   'DAT-01': 'QA-DAT-07452-NATIVE-EDITORIAL-VALIDATION-FULL',
  }
  for req, case_id in scenarios.items():
   with self.subTest(requirement=req):
    row = next(r for r in self.rows if r['Requisito'] == req)
    case = next(c for c in register if c['id'] == case_id)
    acceptance = self.evidence['full_requirement_acceptance'][req]
    self.assertEqual(row['Accettazione Joomla'], 'Superata')
    self.assertEqual(row['Criteri completi superati'], 'Sì')
    self.assertIn(case_id, row['Evidenza accettazione Joomla'])
    self.assertEqual((case['result'], case['scope'], case['requirement_ids']), ('passed', 'full', [req]))
    self.assertEqual(acceptance['evidence_case'], case_id)
    self.assertCountEqual(acceptance['criteria'], [criterion['id'] for criterion in inventory[req]])
    self.assertTrue((ROOT / acceptance['report']).is_file())
  self.check()
 def test_pro04_05_06_software_closure_preserves_manual_results(self):
  inventory = json.loads((ROOT / 'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']
  for requirement, expected in [('PRO-04', 3), ('PRO-05', 2), ('PRO-06', 4)]:
   with self.subTest(requirement=requirement):
    units = inventory[requirement]
    row = next(r for r in self.rows if r['Requisito'] == requirement)
    self.assertEqual(len(units), expected)
    self.assertTrue(all(unit['status'] == 'implemented' and unit['evidence'] for unit in units))
    self.assertEqual(row['Stato implementazione'], 'Completata')
    self.assertTrue(row['Residui implementativi 1.0.0'].startswith('Nessuno'))
    scenario = {
      'PRO-04': 'QA-PRO-07467-EVENING-OVERLAPPING-VIDEO-PARTIAL',
      'PRO-05': 'QA-VIDEO-07444-TRACKED-BLOCKED-NO-MANUAL-CREDIT',
      'PRO-06': 'QA-PRO-07452-TWO-TABS',
    }.get(requirement)
    if requirement in ('PRO-04', 'PRO-05', 'PRO-06'):
     acceptance = self.evidence['full_requirement_acceptance'][requirement]
     self.assertCountEqual(acceptance['criteria'], [unit['id'] for unit in units])
     manual = json.loads((ROOT / 'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases']
     observed = next(case for case in manual if case['id'] == acceptance['evidence_case'])
     self.assertIn(requirement, observed['requirement_ids'])
     self.assertEqual((observed['result'], observed['scope']), ('passed', 'full'))
     self.assertTrue((ROOT / acceptance['report']).is_file())
    self.assertEqual(row['Accettazione Joomla'], 'Superata' if requirement in ('PRO-04', 'PRO-05', 'PRO-06') else 'Parziale')
    if scenario:
     manual = json.loads((ROOT / 'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases']
     partial = next(case for case in manual if case['id'] == scenario)
     self.assertIn(requirement, partial['requirement_ids'])
     self.assertEqual((partial['result'], partial['scope']), ('passed', 'partial'))
    self.assertEqual(row['Criteri completi superati'], 'Sì' if requirement in ('PRO-04', 'PRO-05', 'PRO-06') else 'No')
  self.check()
 def test_scr01_02_03_software_closure_preserves_manual_results(self):
  inventory = json.loads((ROOT / 'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']
  manual_cases = json.loads((ROOT / 'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases']
  for requirement, expected, manual in [('SCR-01', 6, 'Superata'),
                                         ('SCR-02', 4, 'Superata'),
                                         ('SCR-03', 5, 'Superata')]:
   with self.subTest(requirement=requirement):
    units = inventory[requirement]
    row = next(r for r in self.rows if r['Requisito'] == requirement)
    self.assertEqual(len(units), expected)
    self.assertTrue(all(unit['status'] == 'implemented' and unit['evidence'] for unit in units))
    self.assertEqual(row['Stato implementazione'], 'Completata')
    self.assertTrue(row['Residui implementativi 1.0.0'].startswith('Nessuno'))
    self.assertEqual(row['Accettazione Joomla'], manual)
    if requirement == 'SCR-01':
     self.assertIn('QA-SCR-07418-CATALOG-PAGINATION', row['Evidenza accettazione Joomla'])
     acceptance = self.evidence['full_requirement_acceptance'][requirement]
     self.assertEqual(acceptance['evidence_case'], 'QA-SCR-07467-PM-CATALOG-SCR01-FULL')
     self.assertEqual(set(acceptance['criteria']), {unit['id'] for unit in units})
     case = next(item for item in manual_cases if item['id'] == acceptance['evidence_case'])
     self.assertEqual(case['requirement_ids'], [requirement])
     self.assertEqual((case['result'], case['scope']), ('passed', 'full'))
    if requirement == 'SCR-02':
     self.assertIn('QA-SCR-07418-CATEGORY-HIERARCHY', row['Evidenza accettazione Joomla'])
     self.assertIn('QA-SCR-07418-CATEGORY-REASSIGN', row['Evidenza accettazione Joomla'])
     acceptance = self.evidence['full_requirement_acceptance'][requirement]
     self.assertEqual(acceptance['evidence_case'], 'QA-SCR-07441-CATEGORY-ACCESS-DELEGATION-FULL')
     self.assertEqual(set(acceptance['criteria']), {unit['id'] for unit in units})
     case = next(item for item in manual_cases if item['id'] == acceptance['evidence_case'])
     self.assertEqual(case['requirement_ids'], [requirement])
     self.assertEqual((case['result'], case['scope']), ('passed', 'full'))
    if requirement == 'SCR-03':
     self.assertIn('QA-SCR-07418-COURSE-PRESENTATION', row['Evidenza accettazione Joomla'])
     acceptance = self.evidence['full_requirement_acceptance'][requirement]
     self.assertEqual(acceptance['evidence_case'], 'QA-SCR-07467-PM-PUBLIC-COURSE-FULL')
     self.assertEqual(set(acceptance['criteria']), {unit['id'] for unit in units})
     case = next(item for item in manual_cases if item['id'] == acceptance['evidence_case'])
     self.assertEqual(case['requirement_ids'], [requirement])
     self.assertEqual((case['result'], case['scope']), ('passed', 'full'))
    self.assertEqual(row['Criteri completi superati'], 'Sì' if manual == 'Superata' else 'No')
  self.check()
 def test_scr05_07_13_software_closure_preserves_manual_results(self):
  inventory = json.loads((ROOT / 'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']
  for requirement, expected, manual in [('SCR-05', 5, 'Superata'),
                                         ('SCR-07', 6, 'Superata'),
                                         ('SCR-13', 4, 'Superata')]:
   with self.subTest(requirement=requirement):
    units = inventory[requirement]
    row = next(r for r in self.rows if r['Requisito'] == requirement)
    self.assertEqual(len(units), expected)
    self.assertTrue(all(unit['status'] == 'implemented' and unit['evidence'] for unit in units))
    self.assertEqual(row['Stato implementazione'], 'Completata')
    self.assertTrue(row['Residui implementativi 1.0.0'].startswith('Nessuno'))
    self.assertEqual(row['Accettazione Joomla'], manual)
    if requirement == 'SCR-05':
     self.assertIn('QA-SCR-07418-MY-COURSES', row['Evidenza accettazione Joomla'])
     self.assertIn('QA-SCR-07438-SCR05-FULL', row['Evidenza accettazione Joomla'])
     evidence = json.loads((ROOT / 'docs/IMPLEMENTATION_EVIDENCE.json').read_text())['full_requirement_acceptance']['SCR-05']
     self.assertEqual(evidence['evidence_case'], 'QA-SCR-07438-SCR05-FULL')
     self.assertEqual(set(evidence['criteria']), {unit['id'] for unit in units})
    if requirement == 'SCR-07':
     case_id = 'QA-20261220-SCR07-SAVE-RECOVERY-FULL'
     self.assertIn(case_id, row['Evidenza accettazione Joomla'])
     acceptance = self.evidence['full_requirement_acceptance'][requirement]
     self.assertEqual(acceptance['evidence_case'], case_id)
     self.assertEqual(set(acceptance['criteria']), {unit['id'] for unit in units})
     register = json.loads((ROOT / 'docs/MANUAL_QA_EVIDENCE.json').read_text())
     case = next(item for item in register['cases'] if item['id'] == case_id)
     self.assertEqual((case['scope'], case['result']), ('full', 'passed'))
     self.assertEqual(case['requirement_ids'], [requirement])
    if requirement == 'SCR-13':
     case_id = 'QA-20261222-SCR13-FULL'
     self.assertIn(case_id, row['Evidenza accettazione Joomla'])
     acceptance = self.evidence['full_requirement_acceptance'][requirement]
     self.assertEqual(acceptance['evidence_case'], case_id)
     self.assertEqual(set(acceptance['criteria']), {unit['id'] for unit in units})
     register = json.loads((ROOT / 'docs/MANUAL_QA_EVIDENCE.json').read_text())
     case = next(item for item in register['cases'] if item['id'] == case_id)
     self.assertEqual((case['scope'], case['result']), ('full', 'passed'))
     self.assertEqual(case['requirement_ids'], [requirement])
    self.assertEqual(row['Criteri completi superati'], 'Sì' if requirement in ('SCR-05', 'SCR-13') else 'No')
  self.check()
 def test_scr15_core_acceptance_preserves_deferred_scope(self):
  inventory = json.loads((ROOT / 'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']
  units = inventory['SCR-15']
  row = next(r for r in self.rows if r['Requisito'] == 'SCR-15')
  self.assertEqual(len(units), 4)
  self.assertTrue(all(unit['status'] == 'implemented' and unit['evidence'] for unit in units))
  self.assertEqual(row['Stato implementazione'], 'Completata')
  self.assertTrue(row['Residui implementativi 1.0.0'].startswith('Nessuno'))
  self.assertEqual(row['Accettazione Joomla'], 'Superata')
  acceptance = self.evidence['full_requirement_acceptance']['SCR-15']
  self.assertEqual(acceptance['scope'], '1.0.0')
  self.assertEqual(set(acceptance['criteria']), {unit['id'] for unit in units})
  register = json.loads((ROOT / 'docs/MANUAL_QA_EVIDENCE.json').read_text())
  case = next(item for item in register['cases'] if item['id'] == acceptance['evidence_case'])
  self.assertEqual((case['scope'], case['result']), ('full', 'passed'))
  self.assertEqual(case['requirement_ids'], ['SCR-15'])
  self.assertIn('batch avanzati', row['Residui fase 2'])
  self.assertEqual(row['Criteri completi superati'], 'No')
  self.check()
 def test_stu01_02_03_05_software_closure_preserves_manual_results(self):
  inventory = json.loads((ROOT / 'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']
  for requirement, expected in [('STU-01', 4), ('STU-02', 3), ('STU-03', 3), ('STU-05', 2)]:
   with self.subTest(requirement=requirement):
    units = inventory[requirement]
    row = next(r for r in self.rows if r['Requisito'] == requirement)
    self.assertEqual(len(units), expected)
    self.assertTrue(all(unit['status'] == 'implemented' and unit['evidence'] for unit in units))
    self.assertEqual(row['Stato implementazione'], 'Completata')
    self.assertTrue(row['Residui implementativi 1.0.0'].startswith('Nessuno'))
    if requirement in ('STU-01', 'STU-02', 'STU-03'):
     self.assertEqual(row['Accettazione Joomla'], 'Superata')
     self.assertEqual(row['Criteri completi superati'], 'Sì')
     acceptance = self.evidence['full_requirement_acceptance'][requirement]
     prior_case, full_case = {
      'STU-01': ('QA-STU-07467-EVENING-CANCELLED-WITHDRAWN-LANGUAGE-PARTIAL', 'QA-STU-07467-EVENING-DASHBOARD-ALL-BLOCKS-FULL'),
      'STU-02': ('QA-UI-07438-CLASSROOM-OUTLINE-NAVIGATION', 'QA-STU-07441-CLASSROOM-NAVIGATION-MOBILE-FULL'),
      'STU-03': ('QA-STU-07441-MY-COURSES-FRESH-SESSION', 'QA-20261220-STU03-CROSS-DEVICE-RETRY-FULL'),
     }[requirement]
     self.assertEqual(acceptance['evidence_case'], full_case)
     self.assertEqual(acceptance['scope'], '1.0.0')
     self.assertEqual(set(acceptance['criteria']), {unit['id'] for unit in units})
     register = json.loads((ROOT / 'docs/MANUAL_QA_EVIDENCE.json').read_text())
     for evidence_id, scope in [(prior_case, 'partial'), (full_case, 'full')]:
      self.assertIn(evidence_id, row['Evidenza accettazione Joomla'])
      case = next(item for item in register['cases'] if item['id'] == evidence_id)
      self.assertEqual((case['scope'], case['result']), (scope, 'passed'))
      self.assertIn(requirement, case['requirement_ids'])
    else:
     self.assertEqual(row['Accettazione Joomla'], 'Superata')
     register = json.loads((ROOT / 'docs/MANUAL_QA_EVIDENCE.json').read_text())
     for evidence_id in ('QA-07469-DEC18-VIMEO-PLAYBACK-RATE', 'QA-07469-DEC18-VIMEO-CAPTION-LANGUAGE'):
      self.assertIn(evidence_id, row['Evidenza accettazione Joomla'])
      case = next(item for item in register['cases'] if item['id'] == evidence_id)
      self.assertIn(requirement, case['requirement_ids'])
      self.assertEqual((case['scope'], case['result']), ('partial', 'passed'))
     acceptance = self.evidence['full_requirement_acceptance'][requirement]
     self.assertEqual(acceptance['evidence_case'], 'QA-20261224-STU05-REAL-PREFERENCES-FULL')
     self.assertEqual(acceptance['scope'], '1.0.0')
     self.assertEqual(set(acceptance['criteria']), {unit['id'] for unit in units})
     self.assertIn(acceptance['evidence_case'], row['Evidenza accettazione Joomla'])
     full_case = next(item for item in register['cases'] if item['id'] == acceptance['evidence_case'])
     self.assertEqual((full_case['scope'], full_case['result']), ('full', 'passed'))
     self.assertIn(requirement, full_case['requirement_ids'])
     self.assertEqual(row['Criteri completi superati'], 'Sì')
  self.check()
 def test_doc04_closed_technical_evidence_separate_from_joomla_acceptance(self):
  row=next(r for r in self.rows if r['Requisito']=='DOC-04')
  units=json.loads((ROOT/'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']['DOC-04']
  implemented={unit['id'] for unit in units if unit['status']=='implemented'}
  self.assertEqual(implemented,{'criterion_01','criterion_02','criterion_03','criterion_04'})
  self.assertEqual(sum(unit['status']=='unverifiable' for unit in units),0)
  self.assertTrue(all(unit['evidence'] for unit in units if unit['status']=='implemented'))
  self.assertEqual(row['Stato implementazione'],'Completata')
  self.assertEqual(row['Accettazione Joomla'],'Superata')
  case_id='QA-DOC-07467-POPULATED-UPGRADE-COLD-RESTORE'
  self.assertIn(case_id,row['Evidenza accettazione Joomla'])
  register=json.loads((ROOT/'docs/MANUAL_QA_EVIDENCE.json').read_text())
  case=next(c for c in register['cases'] if c['id']==case_id)
  self.assertIn('DOC-04',case['requirement_ids'])
  self.assertEqual((case['scope'],case['result']),('partial','passed'))
  full_id='QA-20261220-DOC04-TECHNICAL-REFERENCE-FULL'
  full=next(c for c in register['cases'] if c['id']==full_id)
  self.assertEqual((full['scope'],full['result']),('full','passed'))
  self.assertEqual(full['requirement_ids'],['DOC-04'])
  self.assertIn(full_id,row['Evidenza accettazione Joomla'])
  acceptance=self.evidence['full_requirement_acceptance']['DOC-04']
  self.assertEqual(acceptance['evidence_case'],full_id)
  self.assertEqual(set(acceptance['criteria']),implemented)
  self.assertIn('Nessuna per DOC-04',row['Verifiche residue 1.0.0'])
  self.assertEqual(row['Criteri completi superati'],'No')
  self.check()
 def test_doc06_field_help_has_traceable_joomla_acceptance(self):
  row=next(row for row in self.rows if row['Requisito']=='DOC-06')
  units=json.loads((ROOT/'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']['DOC-06']
  self.assertEqual(len(units),3)
  self.assertTrue(all(u['status']=='implemented' and u['evidence'] for u in units))
  self.assertEqual(row['Stato implementazione'],'Completata')
  self.assertEqual(row['Accettazione Joomla'],'Superata')
  self.assertEqual(row['Criteri completi superati'],'Sì')
  cases={case['id']:case for case in json.loads(
   (ROOT/'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases']}
  expected={
   'QA-DOC-07441-DOC06-COURSE-HELP':'passed',
   'QA-DOC-07441-DOC06-LESSON-CONDITIONAL':'failed',
  }
  for evidence_id, result in expected.items():
   with self.subTest(case=evidence_id):
    self.assertIn(evidence_id,row['Evidenza accettazione Joomla'])
    self.assertEqual(cases[evidence_id]['scope'],'partial')
    self.assertEqual(cases[evidence_id]['result'],result)
    self.assertIn('DOC-06',cases[evidence_id]['requirement_ids'])
  acceptance=self.evidence['full_requirement_acceptance']['DOC-06']
  full_id='QA-20261224-DOC06-HELP-CUMULATIVE-FULL'
  self.assertEqual(acceptance['evidence_case'],full_id)
  self.assertEqual(acceptance['scope'],'1.0.0')
  self.assertEqual(set(acceptance['criteria']),{u['id'] for u in units})
  self.assertIn(full_id,row['Evidenza accettazione Joomla'])
  self.assertEqual((cases[full_id]['scope'],cases[full_id]['result'],cases[full_id]['requirement_ids']),
                   ('full','passed',['DOC-06']))
  self.check()
 def test_cat01_five_core_criteria_closed_with_traceable_full_joomla_acceptance(self):
  inventory=json.loads((ROOT/'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']
  criteria=inventory['CAT-01']
  row=next(r for r in self.rows if r['Requisito']=='CAT-01')
  self.assertEqual(len(criteria),5)
  self.assertTrue(all(unit['status']=='implemented' and unit['evidence'] for unit in criteria))
  self.assertEqual(row['Stato implementazione'],'Completata')
  self.assertTrue(row['Residui implementativi 1.0.0'].startswith('Nessuno'))
  self.assertEqual(row['Accettazione Joomla'],'Superata')
  self.assertEqual(row['Criteri completi superati'],'Sì')
  acceptance=self.evidence['full_requirement_acceptance']['CAT-01']
  self.assertEqual(acceptance['evidence_case'],'QA-CAT-07438-CAT01-FULL')
  self.assertEqual(set(acceptance['criteria']),{unit['id'] for unit in criteria})
  self.check()
 def test_cat02_has_separate_traceable_joomla_acceptance(self):
  row=next(r for r in self.rows if r['Requisito']=='CAT-02')
  criteria=json.loads((ROOT/'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']['CAT-02']
  self.assertEqual(len(criteria),5)
  self.assertTrue(all(unit['status']=='implemented' and unit['evidence'] for unit in criteria))
  self.assertEqual(row['Stato implementazione'],'Completata')
  self.assertTrue(row['Residui implementativi 1.0.0'].startswith('Nessuno'))
  self.assertEqual(row['Accettazione Joomla'],'Superata')
  self.assertEqual(row['Criteri completi superati'],'Sì')
  acceptance=self.evidence['full_requirement_acceptance']['CAT-02']
  self.assertEqual(acceptance['evidence_case'],'QA-CAT-07441-COURSE-PRESENTATION-FULL')
  self.assertEqual(set(acceptance['criteria']),{unit['id'] for unit in criteria})
  cases=json.loads((ROOT/'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases']
  case=next(c for c in cases if c['id']==acceptance['evidence_case'])
  self.assertEqual((case['requirement_ids'],case['result'],case['scope']),(['CAT-02'],'passed','full'))
  self.assertIn(case['id'],row['Evidenza accettazione Joomla'])
  self.check()
 def test_cat04_five_core_criteria_have_traceable_joomla_acceptance(self):
  row=next(r for r in self.rows if r['Requisito']=='CAT-04')
  criteria=json.loads((ROOT/'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']['CAT-04']
  self.assertEqual(len(criteria),5)
  self.assertTrue(all(unit['status']=='implemented' and unit['evidence'] for unit in criteria))
  self.assertEqual(row['Stato implementazione'],'Completata')
  self.assertTrue(row['Residui implementativi 1.0.0'].startswith('Nessuno'))
  self.assertEqual(row['Criteri completi superati'],'Sì')
  self.assertEqual(row['Accettazione Joomla'],'Superata')
  acceptance=self.evidence['full_requirement_acceptance']['CAT-04']
  self.assertEqual(acceptance['evidence_case'],'QA-CAT-07441-SEO-ROUTES-AND-INDEXING-FULL')
  self.assertEqual(set(acceptance['criteria']),{unit['id'] for unit in criteria})
  cases={case['id']:case for case in json.loads((ROOT/'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases']}
  for case_id,result,scope in [
   ('QA-CAT-07418-SEO-METADATA','passed','partial'),
   ('QA-CAT-07418-SEO-CANONICAL-ROUTES','failed','partial'),
   (acceptance['evidence_case'],'passed','full'),
  ]:
   self.assertIn(case_id,row['Evidenza accettazione Joomla'])
   self.assertEqual(cases[case_id]['scope'],scope)
   self.assertEqual(cases[case_id]['result'],result)
   self.assertIn('CAT-04',cases[case_id]['requirement_ids'])
  self.check()
 def test_secdev01_mvc_acceptance_requires_full_joomla_evidence(self):
  row=next(r for r in self.rows if r['Requisito']=='SECDEV-01')
  units=json.loads((ROOT/'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']['SECDEV-01']
  self.assertEqual(len(units),4)
  self.assertTrue(all(unit['status']=='implemented' and unit['evidence'] for unit in units))
  self.assertEqual(row['Stato implementazione'],'Completata')
  self.assertTrue(row['Residui implementativi 1.0.0'].startswith('Nessuno'))
  self.assertEqual(row['Accettazione Joomla'],'Superata')
  self.assertEqual(row['Criteri completi superati'],'Sì')
  acceptance=self.evidence['full_requirement_acceptance']['SECDEV-01']
  self.assertEqual(acceptance['evidence_case'],'QA-SECDEV-07469-MVC-NATIVE-OVERRIDES-FULL')
  self.assertEqual(acceptance['scope'],'1.0.0')
  self.assertEqual(set(acceptance['criteria']),{unit['id'] for unit in units})
  self.assertTrue((ROOT/acceptance['report']).is_file())
  cases=json.loads((ROOT/'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases']
  case=next(c for c in cases if c['id']==acceptance['evidence_case'])
  self.assertEqual((case['requirement_ids'],case['result'],case['scope']),(['SECDEV-01'],'passed','full'))
  self.assertEqual(case['build'],acceptance['build'])
  self.assertIn(case['id'],row['Evidenza accettazione Joomla'])
  self.assertIn('tests/secdev01-mvc-boundary.py',row['Fonti test parziali'])
  self.check()
 def test_secdev03_software_and_joomla_acceptance(self):
  row=next(r for r in self.rows if r['Requisito']=='SECDEV-03')
  units=json.loads((ROOT/'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']['SECDEV-03']
  self.assertEqual(len(units),4)
  self.assertTrue(all(unit['status']=='implemented' and unit['evidence'] for unit in units))
  self.assertEqual(row['Stato implementazione'],'Completata')
  self.assertTrue(row['Residui implementativi 1.0.0'].startswith('Nessuno'))
  self.assertEqual((row['Accettazione Joomla'],row['Criteri completi superati']),('Superata','Sì'))
  acceptance=self.evidence['full_requirement_acceptance']['SECDEV-03']
  self.assertEqual(acceptance['scope'],'1.0.0')
  self.assertEqual(set(acceptance['criteria']),{unit['id'] for unit in units})
  self.assertTrue((ROOT/acceptance['report']).is_file())
  cases=json.loads((ROOT/'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases']
  case=next(c for c in cases if c['id']==acceptance['evidence_case'])
  self.assertEqual((case['requirement_ids'],case['result'],case['scope']),(['SECDEV-03'],'passed','full'))
  self.assertEqual(case['build'],acceptance['build'])
  self.assertIn(case['id'],row['Evidenza accettazione Joomla'])
  self.assertIn('tests/secdev03-implementation-coverage.py',row['Fonti test parziali'])
  self.check()
 def test_mail11_native_acceptance_covers_every_criterion(self):
  row=next(r for r in self.rows if r['Requisito']=='MAIL-11')
  self.assertEqual(row['Stato implementazione'],'Completata')
  self.assertIn('MailTemplateInstaller.php',row['Fonti implementazione'])
  self.assertEqual((row['Criteri completi superati'],row['Accettazione Joomla']),('Sì','Superata'))
  acceptance=self.evidence['full_requirement_acceptance']['MAIL-11']
  inventory=json.loads((ROOT/'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']['MAIL-11']
  self.assertCountEqual(acceptance['criteria'],[unit['id'] for unit in inventory])
  self.assertEqual(acceptance['build']['version'],'0.74.73-dev')
  cases=json.loads((ROOT/'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases']
  case=next(x for x in cases if x['id']==acceptance['evidence_case'])
  self.assertEqual((case['requirement_ids'],case['result'],case['scope']),(['MAIL-11'],'passed','full'))
  self.assertTrue((ROOT/acceptance['report']).is_file())
  self.check()
 def test_edge14_acl_det02_full_evidence(self):
  inventory=json.loads((ROOT/'docs/FUNCTIONAL_CRITERIA_1.0.0.json').read_text())['requirements']
  register=json.loads((ROOT/'docs/MANUAL_QA_EVIDENCE.json').read_text())['cases']
  for requirement,case_id in [('EDGE-14','QA-20261222-EDGE14-FULL'),
                              ('ACL-DET-02','QA-20261222-ACLDET02-FULL')]:
   with self.subTest(requirement=requirement):
    row=next(r for r in self.rows if r['Requisito']==requirement)
    acceptance=self.evidence['full_requirement_acceptance'][requirement]
    case=next(c for c in register if c['id']==case_id)
    self.assertEqual((row['Criteri completi superati'],row['Accettazione Joomla']),('Sì','Superata'))
    self.assertIn(case_id,row['Evidenza accettazione Joomla'])
    self.assertEqual(acceptance['evidence_case'],case_id)
    self.assertEqual(set(acceptance['criteria']),{u['id'] for u in inventory[requirement]})
    self.assertEqual((case['requirement_ids'],case['scope'],case['result']),([requirement],'full','passed'))
    self.assertTrue((ROOT/acceptance['report']).is_file())
 def test_green_ci_does_not_grant_acceptance(self):
  row=next(r for r in self.rows if r['Verifica automatica']=='Superata'
           and r['Accettazione Joomla']=='Parziale'
           and r['Requisito'] not in self.evidence['full_requirement_acceptance'])
  row['Accettazione Joomla']='Superata'
  with self.assertRaisesRegex(AssertionError,'No full human'):self.check()
 def test_completion_cannot_hide_residual_code(self):
  row=next(r for r in self.rows if r['Stato implementazione']=='Completata')
  row['Residui implementativi 1.0.0']='Implementare ancora un comando.'
  with self.assertRaisesRegex(AssertionError,'residual code'):self.check()
 def test_phase_two_is_not_a_core_gate(self):
  row=next(r for r in self.rows if r['Perimetro 1.0.0']=='Fase 2')
  row['Criteri 1.0.0']='Tutto'
  with self.assertRaisesRegex(AssertionError,'not a core gate'):self.check()
 def test_passing_tests_need_execution_reference(self):
  row=next(r for r in self.rows if r['Verifica automatica']=='Superata')
  row['Evidenza automatica']=''
  with self.assertRaisesRegex(AssertionError,'Unregistered CI'):self.check()
 def test_summary_must_follow_rows(self):
  row=next(r for r in self.rows if r['Accettazione Joomla']=='Parziale'
           and r['Criteri completi superati']=='No')
  row['Accettazione Joomla']='Fallita'
  with self.assertRaisesRegex(AssertionError,'summary drift'):self.check()
if __name__=='__main__':unittest.main()
