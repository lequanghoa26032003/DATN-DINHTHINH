import {HttpClient} from '@angular/common/http';
import {Injectable} from '@angular/core';
import {BehaviorSubject} from 'rxjs';
import {CommonService} from './CommonService';
import { MatDialog } from '@angular/material/dialog';

@Injectable({
  providedIn: 'root',
})
export class ShareService {
  constructor(private httpService: CommonService, private http: HttpClient, public dialog: MatDialog,) {}
  private data: any = [];

  private controlName = new BehaviorSubject([]);
  pageMain = this.controlName.asObservable();

  changePageMain(item: any) {
    setTimeout(() => {
      this.controlName.next(item);
    });
  }

  setData(data: any): void {
    this.data = data;
  }
  
  getData(): any {
    return this.data;
  }
}
